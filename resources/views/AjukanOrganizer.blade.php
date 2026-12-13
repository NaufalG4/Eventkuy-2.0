@extends('layouts.customer')

@section('title', 'Jadi Organizer - EventKuy')

@section('content')
<div class="container my-4 my-lg-5" style="max-width: 1020px;">
    {{-- HEADER --}}
    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">
            <i class="bi bi-briefcase-fill me-1"></i>Program Partner EventKuy
        </span>
        <h2 class="fw-bolder mb-2">Yuk jadi Organizer di EventKuy!</h2>
        <p class="text-muted mb-0" style="max-width: 680px;">
            Gabung dan publikasikan konser, festival, seminar, hingga pameranmu. Kelola penjualan tiket, kuota kategori, dan validasi QR peserta dalam satu platform terpadu.
        </p>
    </div>

    {{-- 3 KARTU KEUNGGULAN PARTNER --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="ek-card p-4 h-100">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 48px; height: 48px; background: var(--ek-primary-soft); color: var(--ek-primary);">
                        <i class="bi bi-sliders2-vertical fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Kelola dengan Mudah</h6>
                        <p class="text-muted small mb-0">Atur harga tiket, kuota kategori, dan jadwal acaramu lewat portal khusus Organizer.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ek-card p-4 h-100">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 48px; height: 48px; background: #e8f5e9; color: #198754;">
                        <i class="bi bi-graph-up-arrow fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Pantau Penjualan</h6>
                        <p class="text-muted small mb-0">Lihat ringkasan grafik pendapatan, tiket terjual, dan daftar peserta per event secara real-time.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ek-card p-4 h-100">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 48px; height: 48px; background: #fff3cd; color: #b45309;">
                        <i class="bi bi-qr-code-scan fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Validasi QR Instan</h6>
                        <p class="text-muted small mb-0">Check-in peserta di lokasi acara jauh lebih cepat dan aman dengan verifikasi kode tiket unik.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ALUR PENDAFTARAN + FORMULIR --}}
    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <h5 class="fw-bold mb-3">Mulai dalam 3 Langkah Mudah</h5>
            <div class="d-flex flex-column gap-3">
                <div class="ek-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">1</span>
                        <div>
                            <h6 class="fw-bold mb-0 small">Lengkapi Data Penanggung Jawab</h6>
                            <small class="text-muted">Isi nomor WhatsApp aktif &amp; profil organisasi/rencana acaramu.</small>
                        </div>
                    </div>
                </div>
                <div class="ek-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">2</span>
                        <div>
                            <h6 class="fw-bold mb-0 small">Verifikasi oleh Admin</h6>
                            <small class="text-muted">Admin meninjau pengajuan demi keamanan transaksi &amp; kepercayaan pembeli.</small>
                        </div>
                    </div>
                </div>
                <div class="ek-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">3</span>
                        <div>
                            <h6 class="fw-bold mb-0 small">Akses Dashboard Organizer</h6>
                            <small class="text-muted">Buat event pertamamu, atur kategori tiket, dan mulai terima pesanan.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="ek-card">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">Formulir Pengajuan Organizer</h5>
                        <small class="text-muted">Proses verifikasi cepat &amp; transparan</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Gratis</span>
                </div>
                <div class="p-4">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('info'))
                        <div class="alert alert-info">{{ session('info') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($user->organizer_request_status === 'pending')
                        <div class="alert alert-warning mb-3">
                            <h6 class="fw-bold mb-1"><i class="bi bi-hourglass-split me-1"></i>Menunggu Persetujuan Admin</h6>
                            <p class="small mb-0">Pengajuan Anda sedang ditinjau oleh Admin. Setelah disetujui, muat ulang halaman untuk mengakses Dashboard Organizer.</p>
                        </div>
                        <div class="bg-light p-3 rounded-3 border">
                            <small class="text-muted d-block mb-1">Keterangan / Organisasi yang diajukan:</small>
                            <p class="mb-0 small">{{ $user->organizer_reason }}</p>
                        </div>
                    @else
                        @if ($user->organizer_request_status === 'rejected')
                            <div class="alert alert-danger small">
                                Pengajuan Anda sebelumnya ditolak oleh Admin. Silakan lengkapi detail organisasi dan ajukan ulang.
                            </div>
                        @endif

                        <form action="{{ route('customer.organizer.request.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="no_hp" class="form-label fw-semibold small">Nomor HP / WhatsApp Aktif</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp"
                                       value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="mb-4">
                                <label for="organizer_reason" class="form-label fw-semibold small">Nama Organisasi &amp; Rencana Event</label>
                                <textarea class="form-control" id="organizer_reason" name="organizer_reason" rows="4"
                                          placeholder="Contoh: Komunitas Musik Nusantara — rencana menyelenggarakan konser indie dan festival budaya di Jakarta..." required>{{ old('organizer_reason', $user->organizer_reason) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-ek-primary w-100 py-2">
                                <i class="bi bi-send-check me-1"></i>Gabung &amp; Ajukan Sekarang
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
