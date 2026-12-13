@extends('layouts.organizer')

@section('title', 'Penjualan')
@section('page_title', 'Penjualan')

@section('content')
<h2 class="mb-4">Laporan Penjualan per Event</h2>

<div class="row g-4">
    @forelse ($events as $event)
        @php
            $terjual = $event->categories->sum('terjual');
            $pendapatan = $event->orders->sum('total_harga');
        @endphp
        <div class="col-12 col-sm-6 col-lg-4">
            <a href="{{ route('organizer.sales.detail', $event) }}" class="card text-decoration-none text-dark shadow-sm h-100">
                <img src="{{ $event->banner_url }}" class="card-img-top" style="height: 160px; object-fit: cover;" alt="{{ $event->judul }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $event->judul }}</h5>
                    <p class="text-muted small mb-2">{{ $event->tanggal_event->format('d M Y') }}</p>
                    <div class="d-flex justify-content-between">
                        <span>Tiket Terjual:</span>
                        <strong>{{ $terjual }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Pendapatan:</span>
                        <strong class="text-success">Rp {{ number_format($pendapatan, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada event untuk ditampilkan.</div>
        </div>
    @endforelse
</div>
@endsection
