@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('page-title', 'Tambah Kategori')

@section('page-description', 'Tambahkan kategori baru untuk pengelompokan tiket.')

@section('content')
<div class="page-content">

    <div class="detail-section">

        <div class="category-form-header">
            <h2>Informasi Kategori</h2>
            <p>Lengkapi informasi kategori yang ingin ditambahkan.</p>
        </div>

        {{-- Pesan validasi --}}
        @if ($errors->any())
            <div class="detail-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('categories.store') }}" method="POST" class="category-form">
            @csrf

            <div class="form-group">
                <label for="name">Nama Kategori</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Hardware"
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
                >{{ old('description') }}</textarea>

                @error('description')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="category-form-actions">
                <button type="submit" class="category-primary-button">
                    Simpan Kategori
                </button>

                <a href="{{ route('categories.index') }}" class="category-secondary-button">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>
@endsection