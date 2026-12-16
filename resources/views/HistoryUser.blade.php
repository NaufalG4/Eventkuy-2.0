@extends('layouts.customer')

@section('title', 'Tiket & Riwayat Pesanan - EventKuy')

@section('content')
<div class="container my-4 my-lg-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Tiket &amp; Riwayat Pesanan</h2>
            <p class="text-muted mb-0">Kelola pesanan yang menunggu pembayaran, ajukan refund, dan akses e-tiket aktifmu.</p>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-ek-primary rounded-pill px-3">Cari Event Lain</a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex flex-column gap-3">
        @forelse ($orders as $order)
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
                $badgeText = $isWaitingAdmin ? 'Menunggu Konfirmasi Admin' : $order->status_pembayaran;
            @endphp
            <div class="ek-card p-3 p-md-4">
                <div class="row align-items-center g-3">
                    <div class="col-md-2">
                        <img src="{{ $order->event->banner_url }}" class="img-fluid rounded-3 w-100" style="height: 90px; object-fit: cover;" alt="{{ $order->event->judul }}">
                    </div>
                    <div class="col-md-5">
                        <div class="d-flex flex-wrap gap-1 mb-1">
                            <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                            @if ($order->kode_promo)
                                <span class="badge bg-primary-subtle text-primary">Promo: {{ $order->kode_promo }}</span>
                            @endif
                            @if ($order->hasUsedTickets())
                                <span class="badge bg-dark">Tiket Sudah Digunakan</span>
                            @endif
                        </div>
                        <h5 class="fw-bold mb-1">{{ $order->event->judul }}</h5>
                        <small class="text-muted d-block">{{ $order->order_number }} &bull; {{ $order->category->nama_kategori }} ({{ $order->quantity }} tiket)</small>
                        @if (in_array($order->status_pembayaran, ['Menunggu Refund', 'Direfund'], true))
                            @if ($order->refund_method)
                                <small class="text-muted d-block mt-1">
                                    <i class="bi bi-wallet2 me-1"></i>Tujuan pengembalian dana: <strong>{{ $order->refund_method }}</strong> ({{ $order->refund_account }})
                                </small>
                            @endif
                            @if ($order->refund_reason)
                                <small class="text-muted d-block mt-1"><i class="bi bi-chat-left-text me-1"></i>Alasan refund: {{ $order->refund_reason }}</small>
                            @endif
                        @endif
                    </div>
                    <div class="col-md-3 text-md-end">
                        <small class="text-muted d-block">Total Pembayaran</small>
                        <span class="ek-price fs-5">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        @if ($order->diskon > 0)
                            <small class="text-success d-block">Hemat Rp {{ number_format($order->diskon, 0, ',', '.') }}</small>
                        @endif
                    </div>
                    <div class="col-md-2 text-md-end d-flex flex-column gap-2">
                        @if ($order->status_pembayaran === 'Sudah Bayar')
                            <a href="{{ route('customer.ticket', $order) }}" class="btn btn-ek-primary w-100">Lihat Tiket</a>
                            @if ($order->canRequestRefund())
                                <button type="button" class="btn btn-outline-danger btn-sm w-100"
                                        data-bs-toggle="modal" data-bs-target="#refundModal{{ $order->id }}">
                                    Ajukan Refund
                                </button>
                            @else
                                <span class="small text-muted text-center">Sudah dipakai</span>
                            @endif
                        @elseif ($order->status_pembayaran === 'Belum Bayar')
                            @if ($isWaitingAdmin)
                                <a href="{{ route('customer.pay', $order) }}" class="btn btn-outline-primary btn-sm w-100">Cek Status</a>
                                <span class="badge bg-info-subtle text-info border py-2">Verifikasi Admin</span>
                            @else
                                <a href="{{ route('customer.pay', $order) }}" class="btn btn-ek-primary w-100">Bayar</a>
                                <form action="{{ route('customer.order.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Batalkan</button>
                                </form>
                            @endif
                        @elseif ($order->status_pembayaran === 'Menunggu Refund')
                            <span class="badge bg-info-subtle text-info border py-2">Menunggu Admin</span>
                        @elseif ($order->status_pembayaran === 'Dibatalkan')
                            <span class="badge bg-danger-subtle text-danger border py-2">Kedaluwarsa</span>
                        @else
                            <span class="badge bg-light text-muted border py-2">Dana Direfund</span>
                        @endif
                    </div>
                </div>
            </div>

            @if ($order->canRequestRefund())
                <div class="modal fade" id="refundModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Ajukan Refund Tiket</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('customer.order.refund', $order) }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="alert alert-info small py-2 mb-3">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Dana sebesar <strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong> akan dikembalikan ke rekening / e-wallet tujuan yang Anda isi dalam <strong>1–3 hari kerja</strong> setelah disetujui Admin. Tiket pada order ini akan dibatalkan.
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small">Tujuan Pengembalian Dana (Bank / E-Wallet)</label>
                                        <select name="refund_method" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Bank atau E-Wallet --</option>
                                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                                            <option value="Transfer Bank BNI">Transfer Bank BNI</option>
                                            <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                                            <option value="GoPay">GoPay</option>
                                            <option value="OVO">OVO</option>
                                            <option value="DANA">DANA</option>
                                            <option value="ShopeePay">ShopeePay</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small">Nomor Rekening / No. E-Wallet &amp; Nama Pemilik</label>
                                        <input type="text" name="refund_account" class="form-control" placeholder="Contoh: 1234567890 a.n. Budi Santoso" required minlength="5">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small">Alasan Pengajuan Refund</label>
                                        <textarea name="refund_reason" class="form-control" rows="3" placeholder="Jelaskan alasan pembatalan / pengajuan refund..." required minlength="5"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">Kirim Pengajuan Refund</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="ek-card text-center py-5">
                <i class="bi bi-ticket-perforated fs-1 text-muted mb-2 d-block"></i>
                <h5 class="fw-bold">Belum ada pesanan tiket</h5>
                <p class="text-muted mb-3">Yuk temukan konser atau event favoritmu sekarang.</p>
                <a href="{{ route('events.index') }}" class="btn btn-ek-primary px-4">Eksplor Event</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
