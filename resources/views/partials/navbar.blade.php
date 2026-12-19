<header class="topbar">

    <!-- PAGE TITLE -->
    <div class="topbar-heading">
        <h1>@yield('page-title', 'Dashboard')</h1>
        <p>@yield('page-description', 'Selamat datang kembali di Hotaru Helpdesk.')</p>
    </div>

    <!-- PROFILE DROPDOWN -->
    <div class="profile-dropdown">

        <button
            type="button"
            class="profile-info"
            id="profileDropdownButton"
            aria-expanded="false"
            aria-controls="profileDropdownMenu"
        >
            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="profile-details">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ ucfirst(auth()->user()->role) }}</span>
            </div>

            <span class="dropdown-arrow">⌄</span>
        </button>

        <!-- DROPDOWN MENU -->
        <div
            class="profile-dropdown-menu"
            id="profileDropdownMenu"
            hidden
        >

            <div class="dropdown-user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ ucfirst(auth()->user()->role) }}</span>
            </div>

            <div class="dropdown-divider"></div>

            <a
                href="{{ url('/profile/change-password') }}"
                class="dropdown-link"
            >
                🔒 Ganti Password
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    ⇥ Keluar
                </button>
            </form>

        </div>

    </div>

</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('profileDropdownButton');
        const menu = document.getElementById('profileDropdownMenu');

        if (!button || !menu) return;

        // Buka dan tutup dropdown
        button.addEventListener('click', function () {
            const isOpen = menu.hidden;

            menu.hidden = !isOpen;
            button.setAttribute('aria-expanded', String(isOpen));
        });

        // Tutup ketika klik di luar dropdown
        document.addEventListener('click', function (event) {
            if (
                !button.contains(event.target) &&
                !menu.contains(event.target)
            ) {
                menu.hidden = true;
                button.setAttribute('aria-expanded', 'false');
            }
        });

        // Tutup menggunakan tombol Escape
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                menu.hidden = true;
                button.setAttribute('aria-expanded', 'false');
            }
        });
    });
</script>