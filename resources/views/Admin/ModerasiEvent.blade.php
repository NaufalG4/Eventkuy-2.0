@extends('layouts.admin')

@section('title', 'Moderasi Event')
@section('page_title', 'Moderasi Event')

@section('content')
<h2 class="fw-bold mb-4">Moderasi Event</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Judul Event</th>
                    <th>Organizer</th>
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
                        <td>{{ $event->organizer->name }}</td>
                        <td>{{ $event->venue }}</td>
                        <td>{{ $event->tanggal_event->format('d M Y') }}</td>
                        <td>
                            <span class="badge {{ $event->status_event === 'Disetujui' ? 'bg-success' : ($event->status_event === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $event->status_event }}
                            </span>
                        </td>
                        <td class="d-flex gap-2">
                            @if ($event->status_event !== 'Disetujui')
                                <form action="{{ route('admin.moderation.approve', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                </form>
                            @endif
                            @if ($event->status_event !== 'Ditolak')
                                <form action="{{ route('admin.moderation.reject', $event) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="catatan_moderasi" value="Event tidak memenuhi syarat moderasi.">
                                    <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada event.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
