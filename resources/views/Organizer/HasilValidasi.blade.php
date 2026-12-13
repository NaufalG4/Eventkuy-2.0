@extends('layouts.organizer')

@section('title', 'Hasil Validasi Tiket')
@section('page_title', 'Hasil Validasi Tiket')

@section('content')
<div class="d-flex flex-column align-items-center justify-content-center gap-3 py-4">
    @if ($alreadyUsed)
        <div class="alert alert-warning text-center w-100" style="max-width: 720px;">
            <h3 class="mb-1">Tiket Sudah Pernah Digunakan!</h3>
            <p class="mb-0">Tiket ini sebelumnya sudah divalidasi pada {{ $ticket->validated_at?->format('d M Y H:i') }}.</p>
        </div>
    @else
        <div class="alert alert-success text-center w-100" style="max-width: 720px;">
            <h3 class="mb-1">Tiket Valid!</h3>
            <p class="mb-0">Tiket ini berhasil divalidasi dan sekarang berstatus Sudah Digunakan.</p>
        </div>
    @endif

    <div class="card shadow-sm w-100" style="max-width: 720px;">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Event</th>
                        <th>Nama Peserta</th>
                        <th>Kategori Tiket</th>
                        <th>Kode Tiket</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $ticket->order->event->judul }}</td>
                        <td>{{ $ticket->order->nama_pemesan }}</td>
                        <td>{{ $ticket->order->category->nama_kategori }}</td>
                        <td class="fw-bold">{{ $ticket->kode_tiket }}</td>
                        <td>
                            <span class="badge {{ $alreadyUsed ? 'bg-warning text-dark' : 'bg-success' }}">
                                {{ $ticket->status_tiket }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('organizer.tickets.validate') }}" class="btn btn-primary mt-2">Kembali Scan / Validasi Tiket</a>
</div>
@endsection
