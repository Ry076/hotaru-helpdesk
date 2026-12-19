<aside class="sidebar">

    <div class="sidebar-brand">
        <img src="{{ asset('images/hotaru-logo-transparent.png') }}" alt="Hotaru Logo">
        <div>
            <h2>HOTARU</h2>
            <span>HELPDESK</span>
        </div>
    </div>

    <div class="sidebar-menu">

        <p class="menu-label">MENU UTAMA</p>

        <a href="{{ route('dashboard') }}"
            class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span>▦</span> Dashboard
        </a>

        @if (auth()->user()->role === 'admin')

            <a href="{{ route('tickets.index') }}"
                class="menu-item {{ request()->routeIs('tickets.index') || request()->routeIs('tickets.show') ? 'active' : '' }}">
                <span>▤</span> Semua Tiket
            </a>

            <a href="{{ route('tickets.create') }}"
                class="menu-item {{ request()->routeIs('tickets.create') ? 'active' : '' }}">
                <span>＋</span> Buat Tiket
            </a>

            <p class="menu-label">MANAJEMEN</p>

            {{-- Manajemen Pengguna --}}
            <a href="{{ route('users.index') }}"
                class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span>♙</span> Pengguna
            </a>

            {{-- Manajemen Petugas --}}
            <a href="{{ route('staff.index') }}"
                class="menu-item {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                <span>♧</span> Petugas
            </a>

            {{-- Manajemen Kategori --}}
            <a href="{{ route('categories.index') }}"
                class="menu-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span>▧</span> Kategori
            </a>

        @elseif (auth()->user()->role === 'staff')

            <a href="{{ route('tickets.index') }}"
                class="menu-item {{ request()->routeIs('tickets.index') || request()->routeIs('tickets.show') ? 'active' : '' }}">
                <span>▤</span> Tiket Saya & Ditugaskan
            </a>

            <a href="{{ route('tickets.create') }}"
                class="menu-item {{ request()->routeIs('tickets.create') ? 'active' : '' }}">
                <span>＋</span> Buat Tiket
            </a>

        @else

            <a href="{{ route('tickets.index') }}"
                class="menu-item {{ request()->routeIs('tickets.index') || request()->routeIs('tickets.show') ? 'active' : '' }}">
                <span>▤</span> Tiket Saya
            </a>

            <a href="{{ route('tickets.create') }}"
                class="menu-item {{ request()->routeIs('tickets.create') ? 'active' : '' }}">
                <span>＋</span> Buat Tiket
            </a>

        @endif

    </div>

</aside>