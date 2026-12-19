@extends('layouts.app')

@section('title', 'Manajemen Pengguna - Hotaru Helpdesk')

@section('page-title', 'Manajemen Pengguna')

@section('page-description', 'Kelola seluruh akun yang terdaftar di Hotaru Helpdesk.')

@section('content')

<style>
    .users-page {
        padding: 28px 36px;
    }

    /* SUMMARY CARDS */

    .users-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .users-summary-card {
        background: #1c1c1c;
        border: 1px solid #383838;
        border-radius: 12px;
        padding: 22px;
    }

    .users-summary-card span {
        color: #aaa;
        font-size: 14px;
    }

    .users-summary-card h2 {
        color: #bae1ce;
        font-size: 28px;
        margin: 12px 0 0;
    }

    /* MAIN PANEL */

    .users-panel {
        background: #1c1c1c;
        border: 1px solid #383838;
        border-radius: 12px;
        padding: 24px;
    }

    .users-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .users-panel-header h2 {
        color: #fff;
        font-size: 20px;
        margin: 0 0 6px;
    }

    .users-panel-header p {
        color: #aaa;
        font-size: 13px;
        margin: 0;
    }

    /* SEARCH AND FILTER */

    .users-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .users-filter input,
    .users-filter select {
        background: #292929;
        color: #fff;
        border: 1px solid #444;
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 13px;
        outline: none;
    }

    .users-filter input {
        flex: 1;
        min-width: 220px;
    }

    .users-filter select {
        min-width: 150px;
    }

    .users-filter input:focus,
    .users-filter select:focus {
        border-color: #bae1ce;
    }

    .users-filter button {
        background: #bae1ce;
        color: #111;
        border: none;
        border-radius: 8px;
        padding: 11px 20px;
        font-weight: 600;
        cursor: pointer;
    }

    .users-filter button:hover {
        background: #a2d2ba;
    }

    .users-reset {
        display: inline-flex;
        align-items: center;
        color: #bae1ce;
        text-decoration: none;
        font-size: 13px;
        padding: 10px;
    }

    /* USER TABLE */

    .users-table-wrapper {
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .users-table th {
        color: #aaa;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        padding: 15px 12px;
        border-bottom: 1px solid #383838;
    }

    .users-table td {
        color: #eee;
        font-size: 13px;
        padding: 16px 12px;
        border-bottom: 1px solid #333;
    }

    .users-table tr:last-child td {
        border-bottom: none;
    }

    .user-name {
        font-weight: 600;
        color: #fff;
    }

    .user-login {
        color: #bae1ce;
        font-size: 12px;
        margin-top: 4px;
    }

    /* ROLE BADGES */

    .user-role {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .role-admin {
        background: #3b3152;
        color: #d5baff;
    }

    .role-staff {
        background: #244238;
        color: #bae1ce;
    }

    .role-user {
        background: #343434;
        color: #ccc;
    }

    /* EDIT BUTTON */

    .user-edit-button {
        display: inline-block;
        background: #292929;
        color: #bae1ce;
        border: 1px solid #555;
        border-radius: 7px;
        padding: 7px 13px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .user-edit-button:hover {
        background: #333;
        border-color: #bae1ce;
    }

    /* ALERT */

    .users-alert {
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .users-alert-success {
        background: #244238;
        color: #bae1ce;
        border: 1px solid #38634f;
    }

    .users-empty {
        text-align: center;
        color: #aaa;
        padding: 35px 15px !important;
    }

    /* PAGINATION */

    .users-pagination {
        margin-top: 24px;
        width: 100%;
        color: #fff;
    }

    .users-pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        width: 100%;
    }

    /* Pagination information */

    .users-pagination nav p {
        color: #fff !important;
        font-size: 13px;
        margin: 0;
    }

    .users-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
    }

    /* Pagination buttons */

    .users-pagination a,
    .users-pagination span[aria-current="page"],
    .users-pagination span[aria-disabled="true"] {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 12px;
        box-sizing: border-box;
        border: 1px solid #444 !important;
        border-radius: 7px !important;
        background: #292929 !important;
        color: #fff !important;
        font-size: 13px;
        line-height: 1;
        text-decoration: none !important;
        white-space: nowrap;
        user-select: none;
    }

    /* Hover */

    .users-pagination a:hover {
        background: #383838 !important;
        border-color: #bae1ce !important;
        color: #bae1ce !important;
    }

    /* Active page */

    .users-pagination span[aria-current="page"] {
        background: #bae1ce !important;
        border-color: #bae1ce !important;
        color: #111 !important;
        font-weight: 700;
        cursor: default;
        box-shadow: none !important;
    }

    .users-pagination span[aria-current="page"] span {
        background: transparent !important;
        border: none !important;
        color: #111 !important;
        padding: 0 !important;
        min-width: auto;
        height: auto;
        box-shadow: none !important;
    }

    /* Disabled buttons */

    .users-pagination span[aria-disabled="true"] {
        color: #777 !important;
        background: #222 !important;
        border-color: #383838 !important;
        cursor: not-allowed;
    }

    /* Pagination icons */

    .users-pagination svg {
        width: 16px;
        height: 16px;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .users-page {
            padding: 22px;
        }

        .users-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .users-page {
            padding: 16px;
        }

        .users-summary {
            grid-template-columns: 1fr;
        }

        .users-panel {
            padding: 16px;
        }

        .users-panel-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .users-filter {
            flex-direction: column;
        }

        .users-filter input,
        .users-filter select,
        .users-filter button {
            width: 100%;
            box-sizing: border-box;
        }

        .users-pagination nav {
            flex-direction: column;
            align-items: flex-start;
        }

        .users-pagination nav > div:last-child {
            justify-content: flex-start;
        }
    }
</style>

<div class="users-page">

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="users-alert users-alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan Pengguna --}}
    <div class="users-summary">

        <div class="users-summary-card">
            <span>Total Pengguna</span>
            <h2>{{ \App\Models\User::count() }}</h2>
        </div>

        <div class="users-summary-card">
            <span>Total Admin & Staff</span>
            <h2>{{ \App\Models\User::whereIn('role', ['admin', 'staff'])->count() }}</h2>
        </div>

        <div class="users-summary-card">
            <span>Total User Biasa</span>
            <h2>{{ \App\Models\User::where('role', 'user')->count() }}</h2>
        </div>

    </div>

    {{-- Daftar Pengguna --}}
    <div class="users-panel">

        <div class="users-panel-header">
            <div>
                <h2>Daftar Pengguna</h2>
                <p>Seluruh akun yang terdaftar di Hotaru Helpdesk.</p>
            </div>
        </div>

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('users.index') }}" method="GET" class="users-filter">

            <input
                type="text"
                name="search"
                placeholder="Cari nama, Login ID, atau email..."
                value="{{ request('search') }}"
            >

            <select name="role">
                <option value="">Semua Role</option>

                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

                <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>
                    Staff
                </option>

                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>
                    User
                </option>
            </select>

            <button type="submit">Cari</button>

            @if (request()->filled('search') || request()->filled('role'))
                <a href="{{ route('users.index') }}" class="users-reset">
                    Reset Filter
                </a>
            @endif

        </form>

        {{-- Tabel Pengguna --}}
        <div class="users-table-wrapper">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($users as $index => $user)

                        <tr>
                            <td>
                                {{ $users->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="user-name">
                                    {{ $user->name }}
                                </div>

                                <div class="user-login">
                                    {{ $user->login_id }}
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="user-role role-{{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('users.edit', $user->id) }}"
                                    class="user-edit-button"
                                >
                                    Edit
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="users-empty">
                                Tidak ada pengguna yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="users-pagination">
            {{ $users->links() }}
        </div>

    </div>

</div>

@endsection