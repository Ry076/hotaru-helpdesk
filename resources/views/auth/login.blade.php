<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hotaru Helpdesk</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="login-container">

        <img
            src="{{ asset('images/hotaru-logo-transparent.png') }}"
            alt="Hotaru Helpdesk Logo"
            class="auth-logo"
        >

        <h1>Hotaru Helpdesk</h1>
        <p>Hotaru Tech Systems</p>

        <h2>Masuk ke Akun</h2>

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div>
                <label for="login_id">Login ID</label>
                <input
                    type="text"
                    id="login_id"
                    name="login_id"
                    placeholder="Masukkan Login ID"
                    value="{{ old('login_id') }}"
                    required
                >
            </div>

            <div>
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan Password"
                    required
                >

                <label class="password-toggle auth-checkbox-row">
                    <input type="checkbox" data-target="password">
                    <span>Tampilkan Password</span>
                </label>
            </div>

            <div class="auth-checkbox-row remember-row">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    value="1"
                >
                <label for="remember">Ingat Saya</label>
            </div>

            <button type="submit">Login</button>
        </form>

        <p>
            Belum memiliki akun?
            <a href="{{ route('register') }}">Daftar Akun Baru</a>
        </p>

    </div>

    <script>
        document.querySelectorAll('.password-toggle input').forEach(toggle => {
            toggle.addEventListener('change', function () {
                const passwordInput = document.getElementById(this.dataset.target);

                passwordInput.type = this.checked ? 'text' : 'password';
            });
        });
    </script>

</body>
</html>