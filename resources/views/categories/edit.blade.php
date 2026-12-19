@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('page-title', 'Edit Kategori')

@section('page-description', 'Perbarui informasi kategori di Hotaru Helpdesk.')

@section('content')
<div class="page-content">

    <div class="detail-section">

        <div class="category-form-header">
            <h2>Informasi Kategori</h2>
            <p>Perbarui informasi kategori yang dipilih.</p>
        </div>

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="detail-alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if (session('error'))
            <div class="detail-error">
                {{ session('error') }}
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

        {{-- Form Edit Kategori --}}
        <form
            action="{{ route('categories.update', $category->id) }}"
            method="POST"
            class="category-form"
        >
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Kategori</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Masukkan nama kategori"
                    maxlength="255"
                    required
                >

                @error('name')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Masukkan deskripsi kategori (opsional)"
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="category-form-actions">
                <button type="submit" class="category-primary-button">
                    Simpan Perubahan
                </button>

                <a href="{{ route('categories.index') }}" class="category-secondary-button">
                    Batal
                </a>
            </div>

        </form>

        {{-- Form Hapus Kategori --}}
        <div class="category-delete-section">

            <h3>Hapus Kategori</h3>

            <p>
                Kategori yang masih digunakan oleh tiket tidak dapat dihapus.
                Jika kategori sudah tidak diperlukan, kamu dapat menghapusnya.
            </p>

            <form
                action="{{ route('categories.destroy', $category->id) }}"
                method="POST"
                onsubmit="return confirm(@js('Apakah Anda yakin ingin menghapus kategori ' . $category->name . '? Tindakan ini tidak dapat dibatalkan.'));"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="category-delete-button">
                    Hapus Kategori
                </button>
            </form>

        </div>

    </div>

</div>
@endsection