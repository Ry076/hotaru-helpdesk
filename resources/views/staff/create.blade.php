@extends('layouts.app')

@section('title', 'Tambah Petugas')

@section('page-title', 'Tambah Petugas')

@section('page-description', 'Buat akun petugas baru untuk Hotaru Helpdesk.')

@section('content')
<div class="page-content">

    <div class="detail-section">

        <div class="category-form-header">
            <h2>Informasi Petugas</h2>
            <p>Lengkapi informasi berikut untuk membuat akun petugas baru.</p>
        </div>

        {{-- Pesan validasi --}}
        @if ($errors->any())
            <div class="detail-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('staff.store') }}"
              method="POST"
              class="category-form">

            @csrf

            {{-- Nama Petugas --}}
            <div class="form-group">
                <label for="name">Nama Petugas</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama petugas"
                    maxlength="255"
                    required
                >

                @error('name')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Login ID --}}
            <div class="form-group">
                <label for="login_id">Login ID</label>

                <input
                    type="text"
                    id="login_id"
                    name="login_id"
                    value="{{ old('login_id') }}"
                    placeholder="Contoh: staff01"
                    maxlength="50"
                    required
                >

                @error('login_id')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Contoh: staff01@hotaru.local"
                    required
                >

                @error('email')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >

                @error('password')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan kembali password"
                    minlength="8"
                    required
                >
            </div>

            {{-- Satu checkbox untuk kedua password --}}
            <div class="auth-checkbox-row">
                <input
                    type="checkbox"
                    id="showPasswords"
                >

                <label for="showPasswords">
                    Tampilkan Password
                </label>
            </div>

            {{-- Tombol --}}
            <div class="category-form-actions">
                <button type="submit" class="category-primary-button">
                    Buat Akun Petugas
                </button>

                <a href="{{ route('staff.index') }}"
                   class="category-secondary-button">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('showPasswords');

        const passwordInput = document.getElementById('password');
        const confirmationInput = document.getElementById('password_confirmation');

        checkbox.addEventListener('change', function () {
            const inputType = this.checked ? 'text' : 'password';

            passwordInput.type = inputType;
            confirmationInput.type = inputType;
        });
    });
</script>
@endpush