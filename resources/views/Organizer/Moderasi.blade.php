@extends('layouts.organizer')

@section('title', 'Status Moderasi')
@section('page_title', 'Moderasi Event')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Status Moderasi Event</h2>
    <a href="{{ route('organizer.events') }}" class="btn btn-outline-primary">Kelola Event</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Judul Event</th>
                    <th>Tanggal</th>
                    <th>Venue</th>
                    <th>Status Moderasi</th>
                    <th>Catatan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td class="fw-semibold">{{ $event->judul }}</td>
                        <td>{{ $event->tanggal_event->format('d M Y') }}</td>
                        <td>{{ $event->venue }}</td>
                        <td>
                            <span class="badge {{ $event->status_event === 'Disetujui' ? 'bg-success' : ($event->status_event === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $event->status_event }}
                            </span>
                        </td>
                        <td>{{ $event->catatan_moderasi ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada event yang diajukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
