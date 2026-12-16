@extends('layouts.admin')

@section('title', 'Pantau Transaksi')
@section('page_title', 'Pantau Transaksi')

@section('content')
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Pantau Transaksi &amp; Refund</h2>
        <p class="text-muted mb-0">Dikelompokkan per acara agar mudah dilacak dan diaudit.</p>
    </div>
    <form action="{{ route('admin.transactions') }}" method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control" style="width: 220px;" placeholder="Cari Order / Nama / Email...">
        <select name="event_id" class="form-select" style="width: 220px;" onchange="this.form.submit()">
            <option value="">Semua Acara</option>
            @foreach ($eventsList as $ev)
                <option value="{{ $ev->id }}" {{ (string) ($eventId ?? '') === (string) $ev->id ? 'selected' : '' }}>
                    {{ $ev->judul }}
                </option>
            @endforeach
        </select>
        <select name="status" class="form-select" style="width: 180px;" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="Sudah Bayar" {{ $status === 'Sudah Bayar' ? 'selected' : '' }}>Sudah Bayar</option>
            <option value="Menunggu Konfirmasi" {{ $status === 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
            <option value="Belum Bayar" {{ $status === 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
            <option value="Menunggu Refund" {{ $status === 'Menunggu Refund' ? 'selected' : '' }}>Menunggu Refund</option>
            <option value="Direfund" {{ $status === 'Direfund' ? 'selected' : '' }}>Direfund</option>
            <option value="Dibatalkan" {{ $status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if (! empty($status) || ! empty($eventId) || ! empty($search))
            <a href="{{ route('admin.transactions') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </form>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@forelse ($groupedOrders as $evId => $eventOrders)
    @php
        $ev = $eventOrders->first()->event;
        $paidTotal = $eventOrders->where('status_pembayaran', 'Sudah Bayar')->sum('total_harga');
        $pendingRefunds = $eventOrders->where('status_pembayaran', 'Menunggu Refund')->count();
    @endphp
    <div class="card shadow-sm mb-4 border-0 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2"
             style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#eventTx{{ $evId }}">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="fw-bold mb-0 text-dark">{{ $ev->judul ?? 'Event Dihapus' }}</h5>
                    @if ($pendingRefunds > 0)
                        <span class="badge bg-info text-dark">{{ $pendingRefunds }} Menunggu Refund</span>
                    @endif
                </div>
                @if ($ev)
                    <small class="text-muted">
                        <i class="bi bi-calendar-event me-1"></i>{{ $ev->tanggal_event->format('d M Y') }} &bull; {{ $ev->kota }}
                    </small>
                @endif
            </div>
            <div class="d-flex align-items-center gap-3 text-md-end">
                <div>
                    <small class="text-muted d-block">Transaksi</small>
                    <span class="fw-bold">{{ $eventOrders->count() }} order</span>
                </div>
                <div>
                    <small class="text-muted d-block">Omzet Lunas</small>
                    <span class="fw-bold text-success">Rp {{ number_format($paidTotal, 0, ',', '.') }}</span>
                </div>
                <i class="bi bi-chevron-down text-muted ms-2"></i>
            </div>
        </div>

        <div id="eventTx{{ $evId }}" class="collapse show">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order No.</th>
                            <th>Pembeli</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Status &amp; Info Refund</th>
                            <th>Aksi Refund</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($eventOrders as $order)
                            @php
                                $isWaitingAdmin = $order->isWaitingAdminConfirmation();
                                $badgeClass = match (true) {
                                    $order->status_pembayaran === 'Sudah Bayar' => 'bg-success',
                                    $order->status_pembayaran === 'Menunggu Refund' => 'bg-info text-dark',
                                    $order->status_pembayaran === 'Direfund' => 'bg-secondary',
                                    $order->status_pembayaran === 'Dibatalkan' => 'bg-danger',
                                    $isWaitingAdmin => 'bg-primary text-white',
                                    default => 'bg-warning text-dark',
                                };
                                $statusLabel = $isWaitingAdmin ? 'Menunggu Konfirmasi' : $order->status_pembayaran;
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $order->order_number }}</td>
                                <td>
                                    <div>{{ $order->nama_pemesan }}</div>
                                    <small class="text-muted">{{ $order->email_pemesan }}</small>
                                </td>
                                <td>{{ $order->category->nama_kategori ?? '-' }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>
                                    <div class="fw-bold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</div>
                                    @if ($order->kode_promo)
                                        <small class="text-success">{{ $order->kode_promo }} (-Rp {{ number_format($order->diskon, 0, ',', '.') }})</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                                    @if ($order->payment_note)
                                        <small class="d-block text-muted mt-1"><i class="bi bi-receipt me-1"></i>{{ $order->payment_note }}</small>
                                    @endif
                                    @if ($order->refund_method)
                                        <small class="d-block text-dark fw-semibold mt-1">
                                            <i class="bi bi-wallet2 me-1 text-primary"></i>{{ $order->refund_method }}: {{ $order->refund_account }}
                                        </small>
                                    @endif
                                    @if ($order->refund_reason)
                                        <small class="d-block text-muted mt-1">{{ $order->refund_reason }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if ($order->status_pembayaran === 'Belum Bayar')
                                        <div class="d-flex gap-1">
                                            <form action="{{ route('admin.transactions.confirm-payment', $order) }}" method="POST"
                                                  onsubmit="return confirm('Konfirmasi pembayaran untuk order {{ $order->order_number }} dan terbitkan E-Tiket?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Konfirmasi Bayar</button>
                                            </form>
                                            <form action="{{ route('admin.transactions.reject-payment', $order) }}" method="POST"
                                                  onsubmit="return confirm('Batalkan pesanan {{ $order->order_number }}?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                            </form>
                                        </div>
                                    @elseif ($order->status_pembayaran === 'Menunggu Refund')
                                        <div class="d-flex gap-1">
                                            <form action="{{ route('admin.transactions.approve-refund', $order) }}" method="POST"
                                                  onsubmit="return confirm('Setujui refund dan kembalikan dana ke {{ addslashes($order->refund_method ?? 'tujuan') }} ({{ addslashes($order->refund_account ?? '-') }})?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                            </form>
                                            <form action="{{ route('admin.transactions.reject-refund', $order) }}" method="POST"
                                                  onsubmit="return confirm('Tolak pengajuan refund ini?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@empty
    <div class="card shadow-sm">
        <div class="card-body text-center text-muted py-5">
            Belum ada transaksi yang sesuai dengan filter.
        </div>
    </div>
@endforelse
@endsection
