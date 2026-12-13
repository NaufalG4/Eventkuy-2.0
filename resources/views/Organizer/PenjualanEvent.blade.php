@extends('layouts.organizer')

@section('title', 'Detail Penjualan - ' . $event->judul)
@section('page_title', 'Detail Penjualan Event')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">{{ $event->judul }}</h2>
        <small class="text-muted">{{ $event->venue }} &bull; {{ $event->tanggal_event->format('d M Y') }}</small>
    </div>
    <a href="{{ route('organizer.sales') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order No.</th>
                    <th>Pembeli</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_number }}</td>
                        <td>{{ $order->nama_pemesan }}</td>
                        <td>{{ $order->category->nama_kategori }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $order->paid_at ? $order->paid_at->format('d M Y H:i') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi terbayar untuk event ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
