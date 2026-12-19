@extends('layouts.app')

@section('title', 'Dashboard Staff - Hotaru Helpdesk')
@section('page-title', 'Dashboard Staff')
@section('page-description', 'Ringkasan tiket yang ditugaskan kepada Anda.')

@section('content')

<section class="dashboard-content">

    <!-- WELCOME -->
    <div class="welcome-section">
        <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p>Berikut adalah ringkasan pekerjaan dan tiket yang ditugaskan kepada Anda.</p>
    </div>

    <!-- STATISTICS -->
    <div class="stats-grid">

        <div class="content-card staff-stat-card">
            <div class="staff-stat-label">Total Tiket</div>
            <div class="staff-stat-value">{{ $stats['total'] }}</div>
            <div class="staff-stat-description">Total tiket yang ditugaskan</div>
        </div>

        <div class="content-card staff-stat-card">
            <div class="staff-stat-label">Tiket Open</div>
            <div class="staff-stat-value">{{ $stats['open'] }}</div>
            <div class="staff-stat-description">Tiket menunggu penanganan</div>
        </div>

        <div class="content-card staff-stat-card">
            <div class="staff-stat-label">Tiket In Progress</div>
            <div class="staff-stat-value">{{ $stats['in_progress'] }}</div>
            <div class="staff-stat-description">Tiket sedang Anda tangani</div>
        </div>

        <div class="content-card staff-stat-card">
            <div class="staff-stat-label">Tiket Resolved</div>
            <div class="staff-stat-value">{{ $stats['resolved'] }}</div>
            <div class="staff-stat-description">Tiket yang telah diselesaikan</div>
        </div>

    </div>

    <!-- ASSIGNED TICKETS -->
    <div class="content-card staff-recent-card">

        <div class="staff-section-header">
            <div>
                <h2>Tiket Ditugaskan</h2>
                <p>Lima tiket terbaru yang ditugaskan kepada Anda.</p>
            </div>

            <a href="{{ route('tickets.index') }}" class="staff-view-all">
                Lihat Semua
            </a>
        </div>

        <div class="staff-table-wrapper">

            <table class="staff-table">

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
                                <span class="staff-status status-{{ $ticket->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="staff-empty">
                                Belum ada tiket yang ditugaskan kepada Anda.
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
    .staff-stat-card {
        padding: 22px;
    }

    .staff-stat-label {
        color: #AAAAAA;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .staff-stat-value {
        color: #BAE1CE;
        font-size: 30px;
        font-weight: 700;
    }

    .staff-stat-description {
        color: #888888;
        font-size: 12px;
        margin-top: 8px;
    }

    .staff-recent-card {
        padding: 24px;
        margin-top: 25px;
    }

    .staff-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .staff-section-header h2 {
        font-size: 18px;
        margin: 0 0 6px;
    }

    .staff-section-header p {
        color: #AAAAAA;
        font-size: 13px;
        margin: 0;
    }

    .staff-view-all {
        color: #BAE1CE;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .staff-view-all:hover {
        text-decoration: underline;
    }

    .staff-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .staff-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .staff-table th,
    .staff-table td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #383838;
        font-size: 13px;
    }

    .staff-table th {
        color: #AAAAAA;
        font-weight: 600;
    }

    .staff-table td {
        color: #EEEEEE;
    }

    .staff-table td a {
        color: #BAE1CE;
        text-decoration: none;
    }

    .staff-table td a:hover {
        text-decoration: underline;
    }

    .staff-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 11px;
        background: #333333;
        color: #FFFFFF;
        white-space: nowrap;
    }

    .staff-empty {
        text-align: center !important;
        color: #AAAAAA !important;
        padding: 30px !important;
    }

    @media (max-width: 768px) {
        .staff-section-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush