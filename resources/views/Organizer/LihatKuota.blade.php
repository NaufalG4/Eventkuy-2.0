@extends('layouts.organizer')

@section('title', 'Lihat Kuota')
@section('page_title', 'Lihat Kuota')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Kuota Tiket</h2>
    <a href="{{ route('organizer.categories') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Event</th>
                    <th>Kategori</th>
                    <th>Kuota Total</th>
                    <th>Terjual</th>
                    <th>Sisa Kuota</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->event->judul }}</td>
                        <td class="fw-semibold">{{ $category->nama_kategori }}</td>
                        <td>{{ $category->kuota }}</td>
                        <td>{{ $category->terjual }}</td>
                        <td class="fw-bold">{{ $category->sisaKuota() }}</td>
                        <td>
                            <span class="badge {{ $category->sisaKuota() > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $category->sisaKuota() > 0 ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data kuota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
