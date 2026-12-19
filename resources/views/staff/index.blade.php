@extends('layouts.app')

@section('title', 'Manajemen Petugas')

@section('page-title', 'Manajemen Petugas')

@section('page-description', 'Kelola dan pantau akun petugas Hotaru Helpdesk.')

@section('content')
<div class="page-content">

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="detail-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="detail-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="detail-section">

        {{-- Header halaman --}}
        <div class="category-page-header">
            <div>
                <h2>Daftar Petugas</h2>
                <p>
                    Daftar akun yang memiliki akses sebagai petugas
                    dalam sistem Hotaru Helpdesk.
                </p>
            </div>

            <a href="{{ route('staff.create') }}"
               class="category-primary-button">
                + Tambah Petugas
            </a>
        </div>

        {{-- Pencarian --}}
        <form action="{{ route('staff.index') }}"
              method="GET"
              class="category-search-form">

            <input
                type="text"
                name="search"
                placeholder="Cari nama, Login ID, atau email petugas..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="category-primary-button">
                Cari
            </button>

            @if (request('search'))
                <a href="{{ route('staff.index') }}"
                   class="category-secondary-button">
                    Reset
                </a>
            @endif

        </form>

        {{-- Tabel petugas --}}
        <div class="category-table-wrapper">

            <table class="category-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Petugas</th>
                        <th>Login ID</th>
                        <th>Email</th>
                        <th>Tanggal Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($staff as $member)

                        <tr>

                            <td>
                                {{ $staff->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $member->name }}</strong>
                            </td>

                            <td>
                                {{ $member->login_id }}
                            </td>

                            <td>
                                {{ $member->email }}
                            </td>

                            <td>
                                {{ $member->created_at
                                    ? $member->created_at->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                <div class="category-action-group">

                                    <a
                                        href="{{ route('users.edit', $member->id) }}"
                                        class="category-edit-button"
                                    >
                                        Edit
                                    </a>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="category-empty">
                                Belum ada akun petugas yang tersedia.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="category-pagination">
            {{ $staff->links() }}
        </div>

    </div>

</div>
@endsection