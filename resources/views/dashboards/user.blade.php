@extends('layouts.app')

@section('title', 'Dashboard User - Hotaru Helpdesk')
@section('page-title', 'Dashboard User')
@section('page-description', 'Pantau laporan dan perkembangan tiket Anda.')

@section('content')

<section class="dashboard-content">

    <!-- WELCOME -->
    <div class="welcome-section">
        <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p>Anda dapat memantau perkembangan laporan melalui Dashboard ini.</p>
    </div>

    <!-- CREATE TICKET BUTTON -->
    <div class="user-create-section">
        <div>
            <h2>Butuh Bantuan?</h2>
            <p>Buat tiket baru untuk melaporkan masalah yang Anda alami.</p>
        </div>

        <a href="{{ route('tickets.create') }}" class="user-create-button">
            + Buat Tiket
        </a>
    </div>

    <!-- STATISTICS -->
    <div class="stats-grid">

        <div class="content-card user-stat-card">
            <div class="user-stat-label">Total Tiket Saya</div>
            <div class="user-stat-value">{{ $stats['total'] }}</div>
            <div class="user-stat-description">Seluruh laporan yang dibuat</div>
        </div>

        <div class="content-card user-stat-card">
            <div class="user-stat-label">Tiket Open</div>
            <div class="user-stat-value">{{ $stats['open'] }}</div>
            <div class="user-stat-description">Menunggu penanganan</div>
        </div>

        <div class="content-card user-stat-card">
            <div class="user-stat-label">Tiket In Progress</div>
            <div class="user-stat-value">{{ $stats['in_progress'] }}</div>
            <div class="user-stat-description">Sedang ditangani petugas</div>
        </div>

        <div class="content-card user-stat-card">
            <div class="user-stat-label">Tiket Resolved</div>
            <div class="user-stat-value">{{ $stats['resolved'] }}</div>
            <div class="user-stat-description">Laporan telah diselesaikan</div>
        </div>

    </div>

    <!-- RECENT TICKETS -->
    <div class="content-card user-recent-card">

        <div class="user-section-header">
            <div>
                <h2>Tiket Terbaru Saya</h2>
                <p>Lima laporan terakhir yang Anda buat.</p>
            </div>

            <a href="{{ route('tickets.index') }}" class="user-view-all">
                Lihat Semua
            </a>
        </div>

        <div class="user-table-wrapper">

            <table class="user-table">

                <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Subjek</th>
                        <th>Kategori</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recentTickets as $ticket)

                        <tr>
                            <td>
                                <a href="{{ route('tickets.show', $ticket->id) }}">
                                    {{ $ticket->ticket_number }}
                                </a>
                            </td>

                            <td>{{ $ticket->subject }}</td>

                            <td>{{ $ticket->category->name ?? '-' }}</td>

                            <td>
                                {{ $ticket->priority->name ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                <span class="user-status status-{{ $ticket->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="user-empty">
                                Anda belum memiliki tiket.
                                Silakan buat tiket baru jika membutuhkan bantuan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</section>

@endsection

@push('styles')
<style>
    .user-create-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        background: #1C1C1C;
        border: 1px solid #444444;
        border-radius: 10px;
        padding: 22px 25px;
        margin-bottom: 25px;
    }

    .user-create-section h2 {
        font-size: 17px;
        margin: 0 0 7px;
    }

    .user-create-section p {
        color: #AAAAAA;
        font-size: 13px;
        margin: 0;
    }

    .user-create-button {
        display: inline-block;
        background: #BAE1CE;
        color: #111111;
        padding: 11px 18px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.2s;
    }

    .user-create-button:hover {
        background: #A2D2BA;
    }

    .user-stat-card {
        padding: 22px;
    }

    .user-stat-label {
        color: #AAAAAA;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .user-stat-value {
        color: #BAE1CE;
        font-size: 30px;
        font-weight: 700;
    }

    .user-stat-description {
        color: #888888;
        font-size: 12px;
        margin-top: 8px;
    }

    .user-recent-card {
        padding: 24px;
        margin-top: 25px;
    }

    .user-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .user-section-header h2 {
        font-size: 18px;
        margin: 0 0 6px;
    }

    .user-section-header p {
        color: #AAAAAA;
        font-size: 13px;
        margin: 0;
    }

    .user-view-all {
        color: #BAE1CE;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .user-view-all:hover {
        text-decoration: underline;
    }

    .user-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .user-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .user-table th,
    .user-table td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #383838;
        font-size: 13px;
    }

    .user-table th {
        color: #AAAAAA;
        font-weight: 600;
    }

    .user-table td {
        color: #EEEEEE;
    }

    .user-table td a {
        color: #BAE1CE;
        text-decoration: none;
    }

    .user-table td a:hover {
        text-decoration: underline;
    }

    .user-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 11px;
        background: #333333;
        color: #FFFFFF;
        white-space: nowrap;
    }

    .user-empty {
        text-align: center !important;
        color: #AAAAAA !important;
        padding: 30px !important;
    }

    @media (max-width: 768px) {
        .user-create-section {
            align-items: flex-start;
            flex-direction: column;
        }

        .user-section-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush