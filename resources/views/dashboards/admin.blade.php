@extends('layouts.app')

@section('title', 'Dashboard Admin - Hotaru Helpdesk')
@section('page-title', 'Dashboard Admin')
@section('page-description', 'Ringkasan aktivitas dan pengelolaan Helpdesk.')

@section('content')

<section class="dashboard-content">

    <!-- WELCOME -->
    <div class="welcome-section">
        <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p>Berikut adalah ringkasan aktivitas Hotaru Helpdesk.</p>
    </div>

    <!-- STATISTICS -->
    <div class="stats-grid">

        <div class="content-card admin-stat-card">
            <div class="admin-stat-label">Total Tiket</div>
            <div class="admin-stat-value">{{ $stats['total'] }}</div>
            <div class="admin-stat-description">Seluruh tiket terdaftar</div>
        </div>

        <div class="content-card admin-stat-card">
            <div class="admin-stat-label">Tiket Open</div>
            <div class="admin-stat-value">{{ $stats['open'] }}</div>
            <div class="admin-stat-description">Tiket baru menunggu penanganan</div>
        </div>

        <div class="content-card admin-stat-card">
            <div class="admin-stat-label">Tiket In Progress</div>
            <div class="admin-stat-value">{{ $stats['in_progress'] }}</div>
            <div class="admin-stat-description">Tiket sedang ditangani</div>
        </div>

        <div class="content-card admin-stat-card">
            <div class="admin-stat-label">Tiket Resolved</div>
            <div class="admin-stat-value">{{ $stats['resolved'] }}</div>
            <div class="admin-stat-description">Tiket berhasil diselesaikan</div>
        </div>

    </div>

    <!-- RECENT TICKETS -->
    <div class="content-card admin-recent-card">

        <div class="admin-section-header">
            <div>
                <h2>Tiket Terbaru</h2>
                <p>Lima tiket terakhir yang dibuat oleh pengguna.</p>
            </div>

            <a href="{{ route('tickets.index') }}" class="admin-view-all">
                Lihat Semua
            </a>
        </div>

        <div class="admin-table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Subjek</th>
                        <th>Pengguna</th>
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

                            <td>{{ $ticket->user->name ?? '-' }}</td>

                            <td>{{ $ticket->category->name ?? '-' }}</td>

                            <td>
                                {{ $ticket->priority->name ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                <span class="admin-status status-{{ $ticket->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="admin-empty">
                                Belum ada tiket yang tersedia.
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
    .admin-stat-card {
        padding: 22px;
    }

    .admin-stat-label {
        color: #AAAAAA;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .admin-stat-value {
        color: #BAE1CE;
        font-size: 30px;
        font-weight: 700;
    }

    .admin-stat-description {
        color: #888888;
        font-size: 12px;
        margin-top: 8px;
    }

    .admin-recent-card {
        padding: 24px;
        margin-top: 25px;
    }

    .admin-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .admin-section-header h2 {
        font-size: 18px;
        margin: 0 0 6px;
    }

    .admin-section-header p {
        color: #AAAAAA;
        font-size: 13px;
        margin: 0;
    }

    .admin-view-all {
        color: #BAE1CE;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .admin-view-all:hover {
        text-decoration: underline;
    }

    .admin-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .admin-table th,
    .admin-table td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #383838;
        font-size: 13px;
    }

    .admin-table th {
        color: #AAAAAA;
        font-weight: 600;
    }

    .admin-table td {
        color: #EEEEEE;
    }

    .admin-table td a {
        color: #BAE1CE;
        text-decoration: none;
    }

    .admin-table td a:hover {
        text-decoration: underline;
    }

    .admin-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 11px;
        background: #333333;
        color: #FFFFFF;
        white-space: nowrap;
    }

    .status-open {
        background: #473B20;
        color: #F5D58A;
    }

    .status-in_progress {
        background: #203D50;
        color: #91D1F5;
    }

    .status-resolved {
        background: #234532;
        color: #A2E0B7;
    }

    .admin-empty {
        text-align: center !important;
        color: #AAAAAA !important;
        padding: 30px !important;
    }

    @media (max-width: 768px) {
        .admin-section-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush