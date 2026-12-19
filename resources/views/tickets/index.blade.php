@extends('layouts.app')

@section('title', 'Daftar Tiket - Hotaru Helpdesk')
@section('page-title', 'Daftar Tiket')
@section('page-description', 'Kelola dan pantau tiket Helpdesk.')

@section('content')
<section class="dashboard-content">

    <div class="welcome-section">
        <h2>Daftar Tiket</h2>
        <p>Berikut tiket yang tersedia sesuai hak akses akun Anda.</p>
    </div>

    <div class="content-card">

        <div class="card-heading">
            <div>
                <h3>Data Tiket</h3>
                <p>Total {{ $tickets->total() }} tiket terdaftar.</p>
            </div>
        </div>

        @if ($tickets->count() > 0)

            <div class="table-wrapper">
                <table class="ticket-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Tiket</th>
                            <th>Subjek</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tickets as $index => $ticket)
                            <tr>
                                <td>{{ $tickets->firstItem() + $index }}</td>
                                <td>{{ $ticket->ticket_number }}</td>
                                <td>{{ $ticket->subject }}</td>
                                <td>{{ $ticket->user->name }}</td>
                                <td>{{ $ticket->category->name }}</td>
                                <td>{{ $ticket->priority->name ?? '-' }}</td>
                                <td>
                                    <span class="ticket-status status-{{ $ticket->status }}">
                                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                    </span>
                                </td>
                                <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a
                                        href="{{ route('tickets.show', $ticket->id) }}"
                                        class="ticket-action-button"
                                    >
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ticket-pagination">
                {{ $tickets->links() }}
            </div>

        @else

            <div class="empty-state">
                <p>Belum ada tiket yang tersedia.</p>
            </div>

        @endif

    </div>

</section>
@endsection