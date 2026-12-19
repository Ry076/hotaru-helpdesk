@extends('layouts.app')

@section('title', 'Detail Tiket - Hotaru Helpdesk')
@section('page-title', 'Detail Tiket')
@section('page-description', 'Informasi lengkap laporan Helpdesk.')

@php
    $canManageStatus = auth()->user()->role === 'admin'
        || (
            auth()->user()->role === 'staff'
            && $ticket->assignments->contains('staff_id', auth()->id())
        );
@endphp

@push('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .detail-section {
        margin-bottom: 22px;
    }

    .detail-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-label {
        display: block;
        color: #AAAAAA;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .detail-value {
        color: #FFFFFF;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .detail-description {
        background: #292929;
        border: 1px solid #444444;
        border-radius: 8px;
        padding: 16px;
        color: #FFFFFF;
        line-height: 1.7;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .detail-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #303C36;
        color: #BAE1CE;
        font-size: 12px;
        font-weight: 600;
    }

    .detail-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .detail-list-item {
        border-bottom: 1px solid #444444;
        padding-bottom: 14px;
    }

    .detail-list-item:last-child {
        border-bottom: none;
    }

    .detail-list-item p {
        margin-top: 5px;
        color: #AAAAAA;
        font-size: 13px;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .detail-back-button {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 7px;
        background: #292929;
        color: #BAE1CE;
        text-decoration: none;
        border: 1px solid #444444;
    }

    .detail-back-button:hover {
        background: #353535;
    }

    .delete-ticket-button {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 7px;
        background: #7D2929;
        color: #FFFFFF;
        border: 1px solid #A94444;
        font: inherit;
        font-weight: 600;
        cursor: pointer;
    }

    .delete-ticket-button:hover {
        background: #A83232;
    }

    .detail-empty {
        color: #AAAAAA;
        font-size: 14px;
    }

    .detail-alert {
        background: #303C36;
        border: 1px solid #BAE1CE;
        border-radius: 8px;
        padding: 12px 16px;
        color: #BAE1CE;
        margin-bottom: 16px;
    }

    .detail-error {
        color: #ff7777;
        font-size: 13px;
        margin-top: 6px;
    }

    .form-group .reply-checkbox {
        display: inline-flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 9px;
        width: fit-content;
        margin: 0;
        color: #AAAAAA;
        font-size: 14px;
        line-height: 1.5;
        cursor: pointer;
    }

    .form-group .reply-checkbox input[type="checkbox"] {
        display: inline-block !important;
        width: 16px !important;
        height: 16px !important;
        min-width: 16px;
        margin: 0 !important;
        padding: 0;
        flex: 0 0 16px;
        accent-color: #BAE1CE;
        cursor: pointer;
    }

    .assignment-form {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .assignment-form label {
        display: block;
        color: #AAAAAA;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .assignment-form select,
    .assignment-form textarea {
        width: 100%;
        padding: 12px;
        background: #292929;
        color: #FFFFFF;
        border: 1px solid #444444;
        border-radius: 7px;
        font: inherit;
    }

    .assignment-form select:focus,
    .assignment-form textarea:focus {
        outline: 1px solid #BAE1CE;
        border-color: #BAE1CE;
    }

    .assignment-submit {
        padding: 11px 16px;
        border: none;
        border-radius: 7px;
        background: #BAE1CE;
        color: #111111;
        font-weight: 600;
        cursor: pointer;
    }

    .assignment-submit:hover {
        background: #A2D2BA;
    }

    @media (max-width: 900px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .detail-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<section class="dashboard-content">

    <div class="detail-actions">

        @if (auth()->user()->role === 'admin')
            <form
                action="{{ route('tickets.destroy', $ticket->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket ini? Semua riwayat balasan, status, dan penugasannya juga akan dihapus. Tindakan ini tidak dapat dibatalkan.');"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="delete-ticket-button">
                    Hapus Tiket
                </button>
            </form>
        @endif

        <a href="{{ route('tickets.index') }}" class="detail-back-button">
            ← Kembali ke Daftar Tiket
        </a>
    </div>

    @if (session('success'))
        <div class="detail-alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="detail-alert" style="border-color: #ff7777; color: #ff9999;">
            Terdapat kesalahan pada data yang dikirim. Silakan periksa kembali formulir.
            @foreach ($errors->all() as $error)
                <p class="detail-error">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="welcome-section">
        <h2>{{ $ticket->subject }}</h2>
        <p>Nomor Tiket: {{ $ticket->ticket_number }}</p>
    </div>

    <div class="detail-grid">

        <!-- KOLOM KIRI -->
        <div>

            <!-- INFORMASI LAPORAN -->
            <div class="content-card detail-section">
                <div class="card-heading">
                    <div>
                        <h3>Informasi Laporan</h3>
                        <p>Informasi utama mengenai tiket ini.</p>
                    </div>
                </div>

                <div class="detail-info-grid">
                    <div>
                        <span class="detail-label">ID Tiket</span>
                        <div class="detail-value">
                            {{ $ticket->ticket_number }}
                        </div>
                    </div>

                    <div>
                        <span class="detail-label">Status</span>
                        <span class="detail-badge">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </div>

                    <div>
                        <span class="detail-label">Tanggal Dibuat</span>
                        <div class="detail-value">
                            {{ $ticket->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div>
                        <span class="detail-label">Terakhir Diperbarui</span>
                        <div class="detail-value">
                            {{ $ticket->updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- DESKRIPSI MASALAH -->
            <div class="content-card detail-section">
                <div class="card-heading">
                    <div>
                        <h3>Deskripsi Masalah</h3>
                        <p>Penjelasan lengkap dari pelapor.</p>
                    </div>
                </div>

                <div class="detail-description">{{ $ticket->description }}</div>
            </div>

            <!-- RIWAYAT STATUS -->
            <div class="content-card detail-section">
                <div class="card-heading">
                    <div>
                        <h3>Riwayat Status</h3>
                        <p>Catatan perubahan status tiket.</p>
                    </div>
                </div>

                <div class="detail-list">
                    @forelse ($ticket->statusHistories->sortByDesc('created_at') as $history)
                        <div class="detail-list-item">
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $history->new_status)) }}
                            </strong>

                            <p>
                                Oleh: {{ $history->changedBy->name ?? 'Tidak diketahui' }}
                            </p>

                            <p>
                                {{ $history->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                            </p>

                            @if ($history->note)
                                <p>{{ $history->note }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="detail-empty">Belum ada riwayat status.</p>
                    @endforelse
                </div>
            </div>

            <!-- PERCAKAPAN TIKET -->
            <div class="content-card detail-section">
                <div class="card-heading">
                    <div>
                        <h3>Percakapan Tiket</h3>
                        <p>Riwayat balasan terkait laporan ini.</p>
                    </div>
                </div>

                <div class="detail-list">
                    @forelse ($replies->sortBy('created_at') as $reply)
                        <div class="detail-list-item">
                            <strong>
                                {{ $reply->user->name ?? 'Pengguna tidak diketahui' }}
                            </strong>

                            <p>
                                {{ ucfirst($reply->user->role ?? 'Pengguna') }}
                                ·
                                {{ $reply->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                            </p>

                            <div class="detail-description" style="margin-top: 10px;">
                                {{ $reply->message }}
                            </div>

                            @if ($reply->is_internal)
                                <span class="detail-badge" style="margin-top: 10px;">
                                    Catatan Internal
                                </span>
                            @endif
                        </div>
                    @empty
                        <p class="detail-empty">
                            Belum ada balasan untuk tiket ini.
                        </p>
                    @endforelse
                </div>

                <!-- FORM BALASAN -->
                <div style="margin-top: 24px;">
                    @if ($canReply)
                        <form action="{{ route('tickets.replies.store', $ticket->id) }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="message">Tulis Balasan</label>

                                <textarea
                                    id="message"
                                    name="message"
                                    rows="4"
                                    required
                                    maxlength="5000"
                                    placeholder="Tuliskan balasan atau informasi tambahan..."
                                >{{ old('message') }}</textarea>

                                @error('message')
                                    <p class="detail-error">{{ $message }}</p>
                                @enderror
                            </div>

                            @if (in_array(auth()->user()->role, ['admin', 'staff']))
                                <div class="form-group">
                                    <label class="reply-checkbox" for="is_internal">
                                        <input
                                            type="checkbox"
                                            id="is_internal"
                                            name="is_internal"
                                            value="1"
                                            {{ old('is_internal') ? 'checked' : '' }}
                                        >
                                        <span>Catatan Internal (hanya Admin dan Staff)</span>
                                    </label>
                                </div>
                            @endif

                            <div class="form-actions">
                                <button type="submit" class="submit-button">
                                    Kirim Balasan
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="detail-description">
                            Tiket ini sudah selesai. Anda masih dapat melihat
                            riwayat percakapan, tetapi tidak dapat mengirim
                            balasan lagi.
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN -->
        <div>

            <!-- PERUBAHAN STATUS -->
            @if ($canManageStatus)
                <div class="content-card detail-section">
                    <div class="card-heading">
                        <div>
                            <h3>Perbarui Status Tiket</h3>
                            <p>Ubah status penanganan tiket ini.</p>
                        </div>
                    </div>

                    <form
                        action="{{ route('tickets.status.update', $ticket->id) }}"
                        method="POST"
                        class="assignment-form"
                    >
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status">Status Tiket</label>

                            <select name="status" id="status" required>
                                <option value="open" {{ old('status', $ticket->status) === 'open' ? 'selected' : '' }}>
                                    Open
                                </option>

                                <option value="pending" {{ old('status', $ticket->status) === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="in_progress" {{ old('status', $ticket->status) === 'in_progress' ? 'selected' : '' }}>
                                    In Progress
                                </option>

                                <option value="resolved" {{ old('status', $ticket->status) === 'resolved' ? 'selected' : '' }}>
                                    Resolved
                                </option>

                                <option value="closed" {{ old('status', $ticket->status) === 'closed' ? 'selected' : '' }}>
                                    Closed
                                </option>
                            </select>

                            @error('status')
                                <p class="detail-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="assignment-submit">
                            Simpan Status
                        </button>
                    </form>
                </div>
            @endif

            <!-- INFORMASI PELAPOR -->
            <div class="content-card detail-section">
                <div class="card-heading">
                    <div>
                        <h3>Informasi Pelapor</h3>
                    </div>
                </div>

                <span class="detail-label">Nama Pelapor</span>
                <div class="detail-value">
                    {{ $ticket->user->name ?? 'Tidak diketahui' }}
                </div>

                <span class="detail-label" style="margin-top: 18px;">
                    Email
                </span>
                <div class="detail-value">
                    {{ $ticket->user->email ?? '-' }}
                </div>
            </div>

            <!-- KLASIFIKASI TIKET -->
            <div class="content-card detail-section">
                <div class="card-heading">
                    <div>
                        <h3>Klasifikasi Tiket</h3>
                    </div>
                </div>

                <span class="detail-label">Kategori</span>
                <div class="detail-value">
                    {{ $ticket->category->name ?? '-' }}
                </div>

                <span class="detail-label" style="margin-top: 18px;">
                    Prioritas
                </span>
                <div class="detail-value">
                    {{ $ticket->priority->name ?? 'Belum ditentukan Admin' }}
                </div>
            </div>

            <!-- PENUGASAN PETUGAS -->
            <div class="content-card detail-section">
                <div class="card-heading">
                    <div>
                        <h3>Penugasan Petugas</h3>
                        <p>Riwayat petugas yang menangani tiket.</p>
                    </div>
                </div>

                @forelse ($ticket->assignments->sortByDesc('assigned_at') as $assignment)
                    <div class="detail-list-item">
                        <strong>
                            {{ $assignment->staff->name ?? 'Petugas tidak diketahui' }}
                        </strong>

                        <p>
                            Ditugaskan oleh:
                            {{ $assignment->assignedBy->name ?? '-' }}
                        </p>

                        <p>
                            {{ $assignment->assigned_at
                                ? \Illuminate\Support\Carbon::parse($assignment->assigned_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i')
                                : '-' }}
                        </p>

                        @if ($assignment->notes)
                            <p>{{ $assignment->notes }}</p>
                        @endif
                    </div>
                @empty
                    <p class="detail-empty">
                        Tiket ini belum ditugaskan kepada petugas.
                    </p>
                @endforelse
            </div>

            <!-- PENGATURAN TIKET KHUSUS ADMIN -->
            @if (auth()->user()->role === 'admin')
                <div class="content-card detail-section">
                    <div class="card-heading">
                        <div>
                            <h3>Pengaturan Tiket</h3>
                            <p>Atur prioritas dan penugasan petugas.</p>
                        </div>
                    </div>

                    <form
                        action="{{ route('tickets.assign', $ticket->id) }}"
                        method="POST"
                        class="assignment-form"
                    >
                        @csrf

                        <div>
                            <label for="priority_id">Prioritas Tiket</label>

                            <select name="priority_id" id="priority_id">
                                <option value="">Belum ditentukan</option>

                                @foreach ($priorities as $priority)
                                    <option
                                        value="{{ $priority->id }}"
                                        {{ old('priority_id', $ticket->priority_id) == $priority->id ? 'selected' : '' }}
                                    >
                                        {{ $priority->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('priority_id')
                                <p class="detail-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="staff_id">Pilih Petugas</label>

                            <select name="staff_id" id="staff_id">
                                <option value="">Tidak menambahkan penugasan</option>

                                @foreach ($staffList as $staff)
                                    <option
                                        value="{{ $staff->id }}"
                                        {{ old('staff_id') == $staff->id ? 'selected' : '' }}
                                    >
                                        {{ $staff->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('staff_id')
                                <p class="detail-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes">Catatan Penugasan</label>

                            <textarea
                                name="notes"
                                id="notes"
                                rows="3"
                                maxlength="1000"
                                placeholder="Catatan tambahan untuk petugas..."
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <p class="detail-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="assignment-submit">
                            Simpan Pengaturan
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</section>
@endsection