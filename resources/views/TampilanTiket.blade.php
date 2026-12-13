@extends('layouts.customer')

@section('title', 'E-Tiket - EventKuy')

@section('content')
<div class="container my-4 my-lg-5">
    <div class="ek-stepper no-print">
        <span class="ek-step done"><i class="bi bi-check-circle-fill"></i> Data Pemesan</span>
        <i class="bi bi-chevron-right text-muted"></i>
        <span class="ek-step done"><i class="bi bi-check-circle-fill"></i> Pembayaran</span>
        <i class="bi bi-chevron-right text-muted"></i>
        <span class="ek-step active"><i class="bi bi-ticket-perforated-fill"></i> E-Tiket Terbit</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h3 class="fw-bold mb-0">E-Tiket Anda</h3>
            <small class="text-muted">Order No: {{ $order->order_number }}</small>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-printer me-1"></i>Cetak E-Tiket
        </button>
    </div>

    @foreach ($order->tickets as $ticket)
        @php
            $ticketBadge = match ($ticket->status_tiket) {
                'Aktif' => 'bg-success',
                'Sudah Digunakan' => 'bg-dark',
                default => 'bg-secondary',
            };
        @endphp
        <div class="ek-ticket-stub mb-4">
            <div class="row g-0">
                <div class="col-md-8 p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 mb-2">{{ $order->category->nama_kategori }}</span>
                            <h4 class="fw-bold mb-1">{{ $order->event->judul }}</h4>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-calendar-event me-1"></i>{{ $order->event->tanggal_event->format('d F Y') }}
                                @if ($order->event->waktu_mulai) &bull; {{ $order->event->waktu_mulai }} @endif
                            </p>
                            <p class="text-muted small mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $order->event->venue }}</p>
                        </div>
                        <span class="badge {{ $ticketBadge }} rounded-pill px-3 py-2">
                            {{ $ticket->status_tiket }}
                        </span>
                    </div>

                    <hr>
                    <div class="row g-3 small">
                        <div class="col-sm-4">
                            <span class="text-muted d-block">Nama Pemegang Tiket</span>
                            <strong class="fs-6">{{ $order->nama_pemesan }}</strong>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted d-block">Harga Tiket</span>
                            <strong class="fs-6">Rp {{ number_format($order->category->harga, 0, ',', '.') }}</strong>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted d-block">Order No.</span>
                            <strong class="fs-6">{{ $order->order_number }}</strong>
                        </div>
                    </div>
                    <p class="small text-muted mt-4 mb-0">
                        <i class="bi bi-info-circle me-1"></i>Tunjukkan QR Code atau Entrant Code di pintu masuk untuk pemindaian petugas.
                    </p>
                </div>

                <div class="col-md-4 ek-ticket-qr-pane p-4 d-flex flex-column align-items-center justify-content-center text-center">
                    <span class="fw-bold text-primary mb-2">EventKuy E-Ticket</span>
                    <div class="qr-code-box bg-white p-2 rounded-3 shadow-sm mb-3 d-flex align-items-center justify-content-center"
                         data-code="{{ $ticket->kode_tiket }}" style="width: 150px; height: 150px;">
                        <img src="/img/qr.webp" alt="QR Tiket" class="img-fluid qr-fallback" style="max-width: 130px;">
                    </div>
                    <small class="text-muted">Entrant Code</small>
                    <h5 class="fw-bolder text-dark tracking-wide mb-0">{{ $ticket->kode_tiket }}</h5>
                </div>
            </div>
        </div>
    @endforeach

    <div class="ek-card p-4 bg-white no-print">
        <h6 class="fw-bold mb-2">Ketentuan Refund &amp; Penggunaan Tiket</h6>
        <ul class="mb-0 small text-muted">
            <li>Pengajuan refund hanya tersedia selama tiket masih berstatus <strong>Aktif</strong> (belum digunakan untuk masuk area event).</li>
            <li>Pengajuan refund ditinjau oleh Admin dan kuota tiket akan dikembalikan apabila disetujui.</li>
            <li>Dana dikembalikan melalui metode pembayaran awal dalam 14 hari kerja.</li>
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    if (typeof QRCode !== 'undefined') {
        document.querySelectorAll('.qr-code-box').forEach(function (box) {
            const code = box.dataset.code;
            if (!code) return;
            box.innerHTML = '';
            new QRCode(box, {
                text: code,
                width: 132,
                height: 132,
                colorDark: '#162238',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        });
    }
</script>
@endpush
