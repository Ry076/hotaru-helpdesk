@extends('layouts.app')

@section('title', 'Ganti Password - Hotaru Helpdesk')
@section('page-title', 'Ganti Password')
@section('page-description', 'Perbarui password akun Hotaru Helpdesk Anda.')

@section('content')
<section class="dashboard-content">

    <div class="welcome-section">
        <h2>Keamanan Akun</h2>
        <p>Gunakan password baru yang kuat dan mudah Anda ingat.</p>
    </div>

    <div class="content-card" style="max-width: 650px;">

        @if (session('success'))
            <div class="detail-alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="detail-alert"
                 style="border-color: #ff7777; color: #ff9999;">
                <ul style="padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.password.update') }}"
              method="POST">

            @csrf
            @method('PUT')

            <!-- PASSWORD LAMA -->
            <div class="form-group">
                <label for="current_password">Password Lama</label>

                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password lama"
                >
            </div>

            <!-- PASSWORD BARU -->
            <div class="form-group">
                <label for="password">Password Baru</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                >
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Masukkan ulang password baru"
                >
            </div>

            <!-- SHOW PASSWORD CHECKBOX -->
            <div class="password-toggle">
                <input
                    type="checkbox"
                    id="showPassword"
                    onchange="togglePasswords()"
                >

                <label for="showPassword">
                    Tampilkan Password
                </label>
            </div>

            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <a href="{{ route('dashboard') }}" class="cancel-button">
                    Kembali
                </a>

                <button type="submit" class="submit-button">
                    Simpan Password
                </button>
            </div>

        </form>
    </div>

</section>

<script>
    function togglePasswords() {
        const passwordFields = [
            'current_password',
            'password',
            'password_confirmation'
        ];

        const checkbox = document.getElementById('showPassword');

        passwordFields.forEach(function (fieldId) {
            const field = document.getElementById(fieldId);

            if (field) {
                field.type = checkbox.checked ? 'text' : 'password';
            }
        });
    }
</script>
@endsection