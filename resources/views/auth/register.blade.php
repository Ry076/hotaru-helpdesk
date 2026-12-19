<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Hotaru Helpdesk</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="register-container">

        <!-- HOTARU LOGO -->
        <img
            src="{{ asset('images/hotaru-logo-transparent.png') }}"
            alt="Hotaru Helpdesk Logo"
            class="auth-logo"
        >

        <h1>Hotaru Helpdesk</h1>
        <p>Hotaru Tech Systems</p>

        <!-- REGISTER FORM -->
        <h2>Daftar Akun Baru</h2>

        <!-- Pesan error -->
        @if ($errors->any())
            <div>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div>
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <div>
                <label for="login_id">Login ID</label>
                <input
                    type="text"
                    id="login_id"
                    name="login_id"
                    placeholder="Buat Login ID"
                    value="{{ old('login_id') }}"
                    required
                >
            </div>

            <div>
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan alamat email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div>
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Buat password"
                    required
                >
            </div>

            <div>
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <!-- SHOW PASSWORD -->
            <label class="password-toggle">
                <input
                    type="checkbox"
                    id="toggle-register-password"
                >
                Tampilkan Password
            </label>

            <button type="submit">Daftar Akun</button>
        </form>

        <!-- LOGIN LINK -->
        <p>
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </p>

    </div>

    <!-- SHOW / HIDE PASSWORD SCRIPT -->
    <script>
        document.getElementById('toggle-register-password').addEventListener('change', function () {
            const password = document.getElementById('password');
            const confirmation = document.getElementById('password_confirmation');

            const inputType = this.checked ? 'text' : 'password';

            password.type = inputType;
            confirmation.type = inputType;
        });
    </script>

</body>
</html>