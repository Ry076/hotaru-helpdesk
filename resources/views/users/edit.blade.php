@extends('layouts.app')

@section('title', 'Edit Pengguna - Hotaru Helpdesk')

@section('page-title', 'Edit Pengguna')

@section('page-description', 'Ubah informasi dan role akun pengguna.')

@section('content')

<div class="page-content">

    <div class="detail-section">

        <h2>Informasi Pengguna</h2>
        <p>Perbarui informasi akun yang dipilih.</p>

        @if (session('error'))
            <div class="detail-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="detail-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Form Edit Pengguna --}}
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Pengguna</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="login_id">Login ID</label>
                <input
                    type="text"
                    id="login_id"
                    name="login_id"
                    value="{{ old('login_id', $user->login_id) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="role">Role Pengguna</label>
                <select id="role" name="role" required>
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                        User
                    </option>

                    <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>
                        Staff
                    </option>

                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>
                </select>
            </div>

            <div class="detail-actions">
                <button type="submit" class="assignment-submit">
                    Simpan Perubahan
                </button>

                <a href="{{ route('users.index') }}" class="detail-back-button">
                    Batal
                </a>
            </div>

        </form>

        {{-- Form Hapus Pengguna --}}
        <div style="margin-top: 30px; padding-top: 22px; border-top: 1px solid #444;">

            <h3 style="color: #ff7777; font-size: 16px; margin-bottom: 8px;">
                Hapus Akun Pengguna
            </h3>

            <p style="color: #aaa; font-size: 13px; margin-bottom: 16px;">
                Penghapusan akun bersifat permanen. Akun yang masih memiliki
                riwayat aktivitas di sistem tidak dapat dihapus.
            </p>

            <form
                action="{{ route('users.destroy', $user->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($user->name) }}? Tindakan ini tidak dapat dibatalkan.');"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    style="
                        background-color: #8b3030;
                        color: #fff;
                        border: 1px solid #a94444;
                        border-radius: 7px;
                        padding: 11px 18px;
                        font-size: 13px;
                        font-weight: 600;
                        cursor: pointer;
                    "
                >
                    Hapus Pengguna
                </button>
            </form>

        </div>

    </div>

</div>

@endsection