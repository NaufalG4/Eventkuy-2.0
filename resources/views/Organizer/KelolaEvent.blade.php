@extends('layouts.organizer')

@section('title', 'Kelola Event')
@section('page_title', 'Kelola Event')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Kelola Event</h2>
    <a href="{{ route('organizer.events.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Event
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Venue</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td class="fw-semibold">{{ $event->judul }}</td>
                        <td>{{ $event->venue }}</td>
                        <td>{{ $event->tanggal_event->format('d M Y') }}</td>
                        <td>
                            <span class="badge {{ $event->status_event === 'Disetujui' ? 'bg-success' : ($event->status_event === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $event->status_event }}
                            </span>
                        </td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('organizer.events.edit', $event) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('organizer.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus event ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada event dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
