@extends('layouts.customer')

@section('title', 'Pembayaran - EventKuy')

@section('content')
<div class="container my-4 my-lg-5">
    <div class="ek-stepper">
        <span class="ek-step done"><i class="bi bi-check-circle-fill"></i> Data Pemesan</span>
        <i class="bi bi-chevron-right text-muted"></i>
        <span class="ek-step active"><i class="bi bi-2-circle-fill"></i> Pembayaran</span>
        <i class="bi bi-chevron-right text-muted"></i>
        <span class="ek-step"><i class="bi bi-3-circle"></i> E-Tiket Terbit</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="ek-card p-4 p-md-5 text-center">
                @php
                    $isWaitingAdmin = $order->isWaitingAdminConfirmation();
                    $payBadge = match(true) {
                        $order->status_pembayaran === 'Sudah Bayar' => 'bg-success',
                        $order->status_pembayaran === 'Dibatalkan' => 'bg-danger',
                        $isWaitingAdmin => 'bg-info text-dark',
                        default => 'bg-warning text-dark',
                    };
                    $payLabel = $isWaitingAdmin ? 'MENUNGGU KONFIRMASI ADMIN' : strtoupper($order->status_pembayaran);
                @endphp
                <span class="badge {{ $payBadge }} rounded-pill px-3 py-2 mb-3">
                    {{ $payLabel }}
                </span>
                <h3 class="fw-bold mb-1">
                    @if ($order->status_pembayaran === 'Dibatalkan')
                        Pesanan Kedaluwarsa / Dibatalkan
                    @elseif ($order->status_pembayaran === 'Sudah Bayar')
                        Pembayaran Dikonfirmasi
                    @elseif ($isWaitingAdmin)
                        Menunggu Verifikasi Admin
                    @else
                        Selesaikan Pembayaran
                    @endif
                </h3>
                <p class="text-muted small mb-2">Order No: <strong>{{ $order->order_number }}</strong></p>
                @if ($order->status_pembayaran === 'Belum Bayar' && ! $isWaitingAdmin && $order->expires_at)
                    <div class="alert alert-warning py-2 px-3 small d-inline-block mb-3">
                        <i class="bi bi-clock me-1"></i>Batas waktu bayar: <strong id="payCountdown" data-expires="{{ $order->expires_at->toIso8601String() }}">--:--:--</strong>
                    </div>
                @endif

                <div class="bg-light rounded-4 p-4 mb-4">
                    <small class="text-muted d-block mb-1">Total Tagihan</small>
                    <div class="ek-price display-6 mb-3">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</div>

                    @if ($order->status_pembayaran !== 'Sudah Bayar')
                        <div class="border-top pt-3 mt-3">
                            <div class="d-flex justify-content-between small mb-3">
                                <span class="text-muted">Metode Pembayaran</span>
                                <span class="badge bg-primary-subtle text-primary px-3 py-1 fw-bold">{{ $order->metode_pembayaran }}</span>
                            </div>

                            @if ($order->metode_pembayaran === 'QRIS')
                                <div class="bg-white border rounded-4 p-4 d-flex flex-column align-items-center">
                                    <span class="fw-bold text-primary small mb-2">
                                        <i class="bi bi-qr-code-scan me-1"></i>Scan QRIS untuk Membayar
                                    </span>
                                    <div id="qrisPayBox"
                                         data-payload="EVENTKUY-QRIS|{{ $order->order_number }}|{{ $order->total_harga }}"
                                         class="p-2 bg-white border rounded-3 mb-2 d-flex align-items-center justify-content-center"
                                         style="width: 180px; height: 180px;">
                                        <img src="/img/qr.webp" alt="QRIS EventKuy" class="img-fluid" style="max-width: 160px;">
                                    </div>
                                    <small class="text-muted">Merchant: <strong>EventKuy Official</strong></small>
                                    <small class="text-muted">Dukung GoPay, OVO, DANA, ShopeePay, dan Mobile Banking</small>
                                </div>
                            @elseif ($order->metode_pembayaran === 'Virtual Account')
                                @php
                                    $vaCode = '8808' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT) . str_pad((string) ($order->user_id % 10000), 4, '0', STR_PAD_LEFT);
                                @endphp
                                <div class="bg-white border rounded-4 p-3 text-start">
                                    <small class="text-muted d-block mb-1">Nomor Virtual Account (BCA / Mandiri / BNI)</small>
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <span class="fs-5 fw-bolder text-primary" id="paymentCode">{{ $vaCode }}</span>
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="copyPaymentCode('{{ $vaCode }}', this)">
                                            <i class="bi bi-clipboard me-1"></i>Salin Kode
                                        </button>
                                    </div>
                                    <small class="text-muted d-block mt-2">Masukkan nomor Virtual Account di atas pada menu transfer VA di m-Banking kamu.</small>
                                </div>
                            @else
                                @php $rekNumber = '1234567890'; @endphp
                                <div class="bg-white border rounded-4 p-3 text-start">
                                    <small class="text-muted d-block mb-1">Transfer Bank BCA a.n. <strong>PT EventKuy Indonesia</strong></small>
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <span class="fs-5 fw-bolder text-primary" id="paymentCode">1234 5678 90</span>
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="copyPaymentCode('{{ $rekNumber }}', this)">
                                            <i class="bi bi-clipboard me-1"></i>Salin Rekening
                                        </button>
                                    </div>
                                    <small class="text-muted d-block mt-2">Cantumkan Order No <strong>{{ $order->order_number }}</strong> pada berita transfer.</small>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="text-start border rounded-3 p-3 mb-4 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Event</span>
                        <strong>{{ $order->event->judul }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Kategori</span>
                        <span>{{ $order->category->nama_kategori }} ({{ $order->quantity }}x)</span>
                    </div>
                    @if ($order->kode_promo)
                        <div class="d-flex justify-content-between mb-1 text-success">
                            <span>Promo ({{ $order->kode_promo }})</span>
                            <strong>- Rp {{ number_format($order->diskon, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Pemesan</span>
                        <span>{{ $order->nama_pemesan }}</span>
                    </div>
                </div>

                @if ($order->status_pembayaran === 'Sudah Bayar')
                    <a href="{{ route('customer.ticket', $order) }}" class="btn btn-success btn-lg w-100 rounded-3">
                        <i class="bi bi-ticket-perforated me-2"></i>Lihat E-Tiket Saya
                    </a>
                @elseif ($order->status_pembayaran === 'Dibatalkan')
                    <div class="alert alert-danger small mb-3">
                        Pesanan ini telah dibatalkan.
                    </div>
                    <a href="{{ route('events.show', $order->event) }}" class="btn btn-ek-primary btn-lg w-100">
                        Pesan Ulang Tiket
                    </a>
                @elseif ($isWaitingAdmin)
                    <div class="alert alert-info text-start small mb-3">
                        <div class="fw-bold mb-1"><i class="bi bi-hourglass-split me-1"></i>Pembayaran Sedang Diverifikasi Admin</div>
                        <div>Konfirmasi Anda telah diterima{{ $order->payment_note ? ' (' . $order->payment_note . ')' : '' }}. Halaman ini otomatis mengarahkan ke E-Tiket begitu Admin menyetujui pembayaran Anda.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('customer.pay', $order) }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-arrow-clockwise me-1"></i>Cek Status Sekarang
                        </a>
                        <a href="{{ route('customer.history') }}" class="btn btn-light border w-100">
                            Riwayat Pesanan
                        </a>
                    </div>
                @else
                    <form action="{{ route('customer.pay.confirm', $order) }}" method="POST" class="mb-2 text-start">
                        @csrf
                        <div class="mb-3">
                            <label for="payment_note" class="form-label small fw-semibold">Catatan / Nama Pengirim / No. Referensi (Opsional)</label>
                            <input type="text" class="form-control" id="payment_note" name="payment_note"
                                   placeholder="Contoh: Transfer a.n. Budi / Ref #88123">
                        </div>
                        <button type="submit" id="confirmPayBtn" class="btn btn-ek-primary btn-lg w-100">
                            <i class="bi bi-send-check me-2"></i>Saya Sudah Bayar (Kirim ke Admin)
                        </button>
                    </form>
                    <form action="{{ route('customer.order.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3">
                            <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js">
    const countdownEl = document.getElementById('payCountdown');
    if (countdownEl) {
        const expTime = new Date(countdownEl.dataset.expires).getTime();
        const updateTimer = () => {
            const diff = expTime - Date.now();
            if (diff <= 0) {
                countdownEl.textContent = 'Waktu Habis';
                const btn = document.getElementById('confirmPayBtn');
                if (btn) btn.disabled = true;
                return;
            }
            const h = String(Math.floor(diff / 3600000)).padStart(2, '0');
            const m = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
            const s = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
            countdownEl.textContent = `${h}:${m}:${s}`;
        };
        updateTimer();
        setInterval(updateTimer, 1000);
    }

    @if ($order->status_pembayaran === 'Belum Bayar' && $order->isWaitingAdminConfirmation())
    setInterval(async () => {
        try {
            const res = await fetch('{{ route('customer.pay.status', $order) }}');
            const data = await res.json();
            if (data.status_pembayaran === 'Sudah Bayar' && data.ticket_url) {
                window.location.href = data.ticket_url;
            } else if (data.status_pembayaran === 'Dibatalkan') {
                window.location.reload();
            }
        } catch (e) {}
    }, 5000);
    @endif
</script>
<script>
    const qrisBox = document.getElementById('qrisPayBox');
    if (qrisBox && typeof QRCode !== 'undefined') {
        const payload = qrisBox.dataset.payload;
        qrisBox.innerHTML = '';
        new QRCode(qrisBox, {
            text: payload,
            width: 160,
            height: 160,
            colorDark: '#162238',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    }

    function copyPaymentCode(code, btn) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(code);
        }
        const original = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin';
        setTimeout(() => { btn.innerHTML = original; }, 1800);
    }
</script>
@endpush
