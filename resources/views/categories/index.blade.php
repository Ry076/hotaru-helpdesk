@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('page-title', 'Manajemen Kategori')

@section('page-description', 'Kelola kategori tiket di Hotaru Helpdesk.')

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

    {{-- Header dan tombol tambah --}}
    <div class="detail-section">
        <div class="category-page-header">
            <div>
                <h2>Daftar Kategori</h2>
                <p>Kelola kategori yang digunakan untuk mengelompokkan tiket.</p>
            </div>

            <a href="{{ route('categories.create') }}" class="category-primary-button">
                + Tambah Kategori
            </a>
        </div>

        {{-- Pencarian --}}
        <form action="{{ route('categories.index') }}" method="GET" class="category-search-form">
            <input
                type="text"
                name="search"
                placeholder="Cari nama atau deskripsi kategori..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="category-primary-button">
                Cari
            </button>

            @if (request('search'))
                <a href="{{ route('categories.index') }}" class="category-secondary-button">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel kategori --}}
        <div class="category-table-wrapper">
            <table class="category-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>

                            <td>
                                {{ $category->description ?: '-' }}
                            </td>

                            <td>
                                @if ($category->is_active)
                                    <span class="category-status active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="category-status inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="category-action-group">

                                    <a
                                        href="{{ route('categories.edit', $category->id) }}"
                                        class="category-edit-button"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('categories.toggle-status', $category->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="category-toggle-button"
                                            onclick="return confirm('Apakah Anda yakin ingin {{ $category->is_active ? 'menonaktifkan' : 'mengaktifkan' }} kategori ini?')"
                                        >
                                            {{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="category-empty">
                                Belum ada kategori yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="category-pagination">
            {{ $categories->links() }}
        </div>
    </div>

</div>
@endsection