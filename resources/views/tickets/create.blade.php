@extends('layouts.app')

@section('title', 'Buat Tiket - Hotaru Helpdesk')
@section('page-title', 'Buat Tiket')
@section('page-description', 'Sampaikan kendala atau masalah yang kamu alami.')

@section('content')
<section class="dashboard-content">

    <div class="welcome-section">
        <h2>Form Pengajuan Tiket</h2>
        <p>Lengkapi informasi berikut agar petugas dapat membantu menyelesaikan kendalamu.</p>
    </div>

    <div class="content-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Laporan</h3>
                <p>Pastikan informasi yang kamu masukkan sudah benar.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="subject">Subjek Laporan</label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    value="{{ old('subject') }}"
                    placeholder="Contoh: Komputer tidak dapat dinyalakan"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if (in_array(auth()->user()->role, ['admin', 'staff']))
                <div class="form-group">
                    <label for="priority_id">Prioritas</label>
                    <select id="priority_id" name="priority_id">
                        <option value="">-- Belum Ditentukan --</option>

                        @foreach ($priorities as $priority)
                            <option
                                value="{{ $priority->id }}"
                                {{ old('priority_id') == $priority->id ? 'selected' : '' }}
                            >
                                {{ $priority->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="form-group">
                <label for="description">Deskripsi Masalah</label>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    placeholder="Jelaskan masalah yang kamu alami secara detail..."
                    required
                >{{ old('description') }}</textarea>
            </div>

            <div class="form-actions">
                <a href="{{ route('tickets.index') }}" class="cancel-button">
                    Batal
                </a>

                <button type="submit" class="submit-button">
                    Kirim Tiket
                </button>
            </div>

        </form>

    </div>

</section>
@endsection