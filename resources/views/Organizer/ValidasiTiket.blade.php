@extends('layouts.organizer')

@section('title', 'Validasi Tiket')
@section('page_title', 'Validasi Tiket')

@section('content')
<div class="d-flex flex-column align-items-center justify-content-center py-4">
    <h2 class="mb-3">Validasi Tiket</h2>
    <p class="text-muted text-center mb-4">Scan QR Code tiket peserta dengan kamera atau masukkan kode tiket secara manual.</p>

    @if ($errors->any())
        <div class="alert alert-danger w-100" style="max-width: 520px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-sm w-100" style="max-width: 520px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold small text-muted">Pilih Metode Check-in</span>
                <button type="button" class="btn btn-outline-primary btn-sm" id="toggleScannerBtn">
                    <i class="bi bi-qr-code-scan me-1"></i>Scan QR via Kamera
                </button>
            </div>

            <div id="qrScannerWrapper" class="d-none mb-3">
                <div id="qr-reader" class="rounded overflow-hidden border" style="width: 100%;"></div>
                <small class="text-muted d-block text-center mt-2">Arahkan kamera ke QR Code pada E-Tiket peserta.</small>
            </div>

            <form action="{{ route('organizer.tickets.check') }}" method="POST" id="validateTicketForm">
                @csrf
                <div class="mb-3">
                    <label for="kode_tiket" class="form-label fw-semibold">Kode Tiket</label>
                    <input type="text" class="form-control form-control-lg text-uppercase" id="kode_tiket" name="kode_tiket"
                           value="{{ old('kode_tiket') }}" placeholder="Contoh: 1GV-87H-39V" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary w-100">Validasi Tiket</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const toggleBtn = document.getElementById('toggleScannerBtn');
    const wrapper = document.getElementById('qrScannerWrapper');
    const codeInput = document.getElementById('kode_tiket');
    const form = document.getElementById('validateTicketForm');
    let html5QrCode = null;
    let scanning = false;

    async function stopScanner() {
        if (html5QrCode && scanning) {
            try {
                await html5QrCode.stop();
                await html5QrCode.clear();
            } catch (e) {}
            scanning = false;
        }
        wrapper.classList.add('d-none');
        toggleBtn.innerHTML = '<i class="bi bi-qr-code-scan me-1"></i>Scan QR via Kamera';
    }

    toggleBtn?.addEventListener('click', async () => {
        if (scanning) {
            await stopScanner();
            return;
        }
        if (typeof Html5Qrcode === 'undefined') {
            alert('Library scanner kamera gagal dimuat. Pastikan koneksi internet aktif atau masukkan kode secara manual.');
            return;
        }

        wrapper.classList.remove('d-none');
        toggleBtn.innerHTML = '<i class="bi bi-x-circle me-1"></i>Tutup Kamera';
        html5QrCode = new Html5Qrcode('qr-reader');

        try {
            await html5QrCode.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                async (decodedText) => {
                    codeInput.value = decodedText.trim().toUpperCase();
                    await stopScanner();
                    form.submit();
                },
                () => {}
            );
            scanning = true;
        } catch (err) {
            alert('Tidak dapat mengakses kamera. Pastikan izin kamera diizinkan di browser.');
            await stopScanner();
        }
    });
</script>
@endpush
