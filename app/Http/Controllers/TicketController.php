<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use App\Models\Assignment;
use App\Models\TicketReply;
use App\Models\TicketStatusHistory;
use App\Models\User;
use App\Models\Priority;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    // Menampilkan tiket berdasarkan role pengguna
    public function index()
    {
        $user = auth()->user();

        $query = Ticket::with([
            'user',
            'category',
            'priority'
        ]);

        if ($user->role === 'admin') {
            // Admin dapat melihat seluruh tiket.
        } elseif ($user->role === 'staff') {
            // Staff melihat tiket yang ditugaskan kepadanya
            // dan tiket yang dibuat menggunakan akunnya sendiri.
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('assignments', function ($assignmentQuery) use ($user) {
                        $assignmentQuery->where('staff_id', $user->id);
                    });
            });
        } elseif ($user->role === 'user') {
            // User hanya melihat tiket miliknya sendiri.
            $query->where('user_id', $user->id);
        } else {
            abort(403);
        }

        $tickets = $query
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    // Menampilkan form pembuatan tiket
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Hanya Admin dan Staff yang mendapatkan pilihan prioritas.
        $priorities = in_array(auth()->user()->role, ['admin', 'staff'])
            ? Priority::orderBy('id')->get()
            : collect();

        return view('tickets.create', compact('categories', 'priorities'));
    }

    // Menyimpan tiket baru
    public function store(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'subject' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
        ];

        // Admin dan Staff boleh menentukan prioritas saat membuat tiket.
        if (in_array($user->role, ['admin', 'staff'])) {
            $rules['priority_id'] = [
                'nullable',
                'exists:priorities,id',
            ];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $user) {
            $date = now()->format('Ymd');

            $lastTicket = Ticket::whereDate('created_at', today())
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $sequence = $lastTicket
                ? ((int) substr($lastTicket->ticket_number, -4)) + 1
                : 1;

            $ticketNumber = 'HTST-' . $date . '-' .
                str_pad($sequence, 4, '0', STR_PAD_LEFT);

            $priorityId = in_array($user->role, ['admin', 'staff'])
                ? ($validated['priority_id'] ?? null)
                : null;

            $ticket = Ticket::create([
                'ticket_number' => $ticketNumber,
                'user_id' => $user->id,
                'category_id' => $validated['category_id'],
                'priority_id' => $priorityId,
                'subject' => $validated['subject'],
                'description' => $validated['description'],
                'status' => 'open',
            ]);

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $user->id,
                'old_status' => null,
                'new_status' => 'open',
                'note' => 'Tiket dibuat.',
            ]);
        });

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket berhasil dibuat.');
    }

    // Menampilkan detail tiket
    public function show(Ticket $ticket)
    {
        $user = auth()->user();

        $ticket->load([
            'user',
            'category',
            'priority',
            'assignments.staff',
            'assignments.assignedBy',
            'replies.user',
            'statusHistories.changedBy',
        ]);

        // Hak akses berdasarkan role.
        if ($user->role === 'user') {
            abort_unless($ticket->user_id === $user->id, 403);

        } elseif ($user->role === 'staff') {
            $isAssigned = $ticket->assignments
                ->contains('staff_id', $user->id);

            $isOwner = $ticket->user_id === $user->id;

            abort_unless($isAssigned || $isOwner, 403);

        } elseif ($user->role !== 'admin') {
            abort(403);
        }

        // Balasan internal hanya terlihat oleh Admin dan Staff.
        $replies = $user->role === 'user'
            ? $ticket->replies->where('is_internal', false)
            : $ticket->replies;

        // User hanya dapat membalas tiket yang masih aktif.
        $canReply = $user->role !== 'user'
            || in_array($ticket->status, ['open', 'in_progress']);

        // Data untuk pengaturan tiket Admin.
        $staffList = User::where('role', 'staff')
            ->orderBy('name')
            ->get();

        $priorities = Priority::orderBy('id')->get();

        return view('tickets.show', compact(
            'ticket',
            'replies',
            'canReply',
            'staffList',
            'priorities'
        ));
    }

    // Menugaskan Staff dan mengatur prioritas tiket (Admin)
    public function assign(Request $request, Ticket $ticket)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'staff_id' => [
                'nullable',
                Rule::exists('users', 'id')
                    ->where(fn ($query) => $query->where('role', 'staff')),
            ],

            'priority_id' => [
                'nullable',
                'exists:priorities,id',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($validated, $ticket) {
            // Mengatur prioritas tiket.
            $ticket->priority_id = $validated['priority_id'] ?? null;
            $ticket->save();

            // Membuat riwayat penugasan jika Staff dipilih.
            if (!empty($validated['staff_id'])) {
                Assignment::create([
                    'ticket_id' => $ticket->id,
                    'staff_id' => $validated['staff_id'],
                    'assigned_by' => auth()->id(),
                    'assigned_at' => now(),
                    'notes' => $validated['notes'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('tickets.show', $ticket->id)
            ->with('success', 'Prioritas dan penugasan tiket berhasil diperbarui.');
    }

    // Menyimpan balasan tiket
    public function storeReply(Request $request, Ticket $ticket)
    {
        $user = auth()->user();

        // Memeriksa hak akses.
        if ($user->role === 'user') {
            abort_unless($ticket->user_id === $user->id, 403);

            // User tidak boleh membalas tiket yang sudah selesai.
            abort_unless(
                in_array($ticket->status, ['open', 'in_progress']),
                403,
                'Tiket ini sudah selesai dan tidak dapat dibalas lagi.'
            );

        } elseif ($user->role === 'staff') {
            $isAssigned = $ticket->assignments()
                ->where('staff_id', $user->id)
                ->exists();

            $isOwner = $ticket->user_id === $user->id;

            abort_unless($isAssigned || $isOwner, 403);

        } elseif ($user->role !== 'admin') {
            abort(403);
        }

        // Validasi isi balasan.
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        // User biasa tidak boleh membuat catatan internal.
        $isInternal = in_array($user->role, ['admin', 'staff'])
            && $request->boolean('is_internal');

        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $validated['message'],
            'is_internal' => $isInternal,
        ]);

        return redirect()
            ->route('tickets.show', $ticket->id)
            ->with('success', 'Balasan berhasil dikirim.');
    }

    // Memperbarui status tiket
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $user = auth()->user();

        // Admin dapat mengubah semua tiket.
        if ($user->role === 'admin') {
            // Tidak perlu pemeriksaan penugasan.

        } elseif ($user->role === 'staff') {
            // Staff hanya dapat mengubah tiket yang ditugaskan kepadanya.
            // Tiket buatan sendiri tidak otomatis memberikan izin ini.
            $isAssigned = $ticket->assignments()
                ->where('staff_id', $user->id)
                ->exists();

            abort_unless($isAssigned, 403);

        } else {
            abort(403, 'Anda tidak memiliki izin untuk mengubah status tiket.');
        }

        $validated = $request->validate([
            'status' => [
                'required',
                'in:open,pending,in_progress,resolved,closed',
            ],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        // Tidak perlu menyimpan jika status tidak berubah.
        if ($ticket->status === $validated['status']) {
            return redirect()
                ->route('tickets.show', $ticket->id)
                ->with('success', 'Status tiket tidak mengalami perubahan.');
        }

        DB::transaction(function () use ($ticket, $validated, $user) {
            $oldStatus = $ticket->status;
            $newStatus = $validated['status'];

            // Memperbarui status tiket.
            $ticket->update([
                'status' => $newStatus,
            ]);

            // Mencatat perubahan ke riwayat status.
            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $user->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $validated['note'] ?? 'Status tiket diperbarui.',
            ]);
        });

        return redirect()
            ->route('tickets.show', $ticket->id)
            ->with('success', 'Status tiket berhasil diperbarui.');
    }

    // Menghapus tiket (khusus Admin)
    public function destroy(Ticket $ticket)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        DB::transaction(function () use ($ticket) {
            // Menghapus seluruh balasan tiket.
            TicketReply::where('ticket_id', $ticket->id)->delete();

            // Menghapus riwayat status.
            TicketStatusHistory::where('ticket_id', $ticket->id)->delete();

            // Menghapus riwayat penugasan.
            Assignment::where('ticket_id', $ticket->id)->delete();

            // Menghapus tiket utama.
            $ticket->delete();
        });

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }
}