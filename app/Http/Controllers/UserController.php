<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // Memastikan hanya Admin yang dapat mengakses fitur ini.
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    }


    // ==========================================
    // USER MANAGEMENT
    // ==========================================

    // Menampilkan seluruh pengguna.
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['admin', 'staff', 'user'])],
        ]);

        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('login_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }


    // Menampilkan formulir edit pengguna.
    public function edit(User $user)
    {
        $this->authorizeAdmin();

        return view('users.edit', compact('user'));
    }


    // Menyimpan perubahan data pengguna.
    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin();

        // Menyeragamkan Login ID dan email menjadi huruf kecil.
        $request->merge([
            'login_id' => strtolower(trim($request->login_id ?? '')),
            'email' => strtolower(trim($request->email ?? '')),
        ]);

        // Validasi data pengguna.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'login_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'login_id')->ignore($user->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'staff', 'user']),
            ],
        ]);

        // Admin tidak boleh mengubah role akunnya sendiri.
        if (
            auth()->id() === $user->id &&
            $validated['role'] !== $user->role
        ) {
            return back()
                ->withErrors([
                    'role' => 'Anda tidak dapat mengubah role akun sendiri.',
                ])
                ->withInput();
        }

        // Memastikan selalu ada minimal satu Admin.
        if (
            $user->role === 'admin' &&
            $validated['role'] !== 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()
                ->withErrors([
                    'role' => 'Tidak dapat mengubah role Admin terakhir.',
                ])
                ->withInput();
        }

        // Menyimpan perubahan.
        $user->name = $validated['name'];
        $user->login_id = $validated['login_id'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }


    // Menghapus akun pengguna.
    public function destroy(User $user)
    {
        $this->authorizeAdmin();

        // Admin tidak boleh menghapus akunnya sendiri.
        if (auth()->id() === $user->id) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        // Memastikan selalu ada minimal satu Admin.
        if (
            $user->role === 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()->with(
                'error',
                'Admin terakhir tidak dapat dihapus.'
            );
        }

        // Memeriksa apakah pengguna memiliki tiket.
        $hasTickets = DB::table('tickets')
            ->where('user_id', $user->id)
            ->exists();

        // Memeriksa riwayat balasan tiket.
        $hasReplies = DB::table('ticket_replies')
            ->where('user_id', $user->id)
            ->exists();

        // Memeriksa riwayat penugasan petugas.
        $hasAssignments = DB::table('assignments')
            ->where('staff_id', $user->id)
            ->orWhere('assigned_by', $user->id)
            ->exists();

        // Memeriksa riwayat perubahan status tiket.
        $hasStatusHistory = DB::table('ticket_status_histories')
            ->where('changed_by', $user->id)
            ->exists();

        // Menolak penghapusan jika masih ada riwayat aktivitas.
        if (
            $hasTickets ||
            $hasReplies ||
            $hasAssignments ||
            $hasStatusHistory
        ) {
            return back()->with(
                'error',
                'Pengguna tidak dapat dihapus karena masih memiliki riwayat aktivitas di sistem.'
            );
        }

        // Menghapus akun.
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }


    // ==========================================
    // STAFF MANAGEMENT
    // ==========================================

    // Menampilkan daftar khusus petugas.
    public function staffIndex(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = User::where('role', 'staff');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('login_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $staff = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('staff.index', compact('staff'));
    }


    // Menampilkan formulir tambah petugas.
    public function staffCreate()
    {
        $this->authorizeAdmin();

        return view('staff.create');
    }


    // Memproses pembuatan akun petugas baru.
    public function staffStore(Request $request)
    {
        $this->authorizeAdmin();

        // Menyeragamkan Login ID dan email.
        $request->merge([
            'login_id' => strtolower(trim($request->login_id ?? '')),
            'email' => strtolower(trim($request->email ?? '')),
        ]);

        // Validasi data petugas.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'login_id' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:users,login_id',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // Membuat akun dengan role Staff secara otomatis.
        $staff = new User();

        $staff->name = $validated['name'];
        $staff->login_id = $validated['login_id'];
        $staff->email = $validated['email'];
        $staff->password = Hash::make($validated['password']);
        $staff->role = 'staff';

        $staff->save();

        return redirect()
            ->route('staff.index')
            ->with('success', 'Akun petugas berhasil dibuat.');
    }
}