@extends('layouts.customer')

@section('title', 'Pusat Bantuan - EventKuy')

@section('content')
<div class="container my-5" style="max-width: 860px;">
    <div class="ek-card p-4 p-md-5">
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">FAQ &amp; Bantuan</span>
        <h2 class="fw-bold mb-2">Pusat Bantuan EventKuy</h2>
        <p class="text-muted small mb-4">Jawaban cepat seputar pembelian tiket, pembayaran, refund, hingga kemitraan Organizer.</p>

        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Bagaimana cara memesan tiket dan mendapatkan E-Tiket?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body small text-muted">
                        Pilih event yang kamu inginkan, tentukan kategori dan jumlah tiket, periksa data pemesan (otomatis terisi dari profil), pilih metode pembayaran (Transfer Bank, QRIS, atau Virtual Account), lalu konfirmasi pembayaran. E-Tiket dan QR Code langsung aktif di halaman Tiket Saya.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        Bagaimana cara menggunakan kode promo?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body small text-muted">
                        Pada halaman Detail Pemesan sebelum lanjut ke pembayaran, masukkan kode promo yang tersedia di kolom <strong>Punya Kode Promo?</strong> lalu klik <strong>Terapkan</strong> untuk melihat potongan harga secara langsung.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Apakah tiket yang sudah dibayar bisa direfund?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body small text-muted">
                        Bisa, selama seluruh tiket dalam pesanan tersebut masih berstatus <strong>Aktif</strong> (belum di-scan di pintu masuk). Buka menu <strong>Riwayat Pesanan</strong> lalu klik <strong>Ajukan Refund</strong> untuk ditinjau oleh Admin.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                        Bagaimana cara mendaftar menjadi Event Organizer?
                    </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body small text-muted">
                        Masuk ke akun Customer kamu, buka menu garis tiga di pojok kanan atas, lalu pilih <strong>Jadi Organizer</strong>. Setelah pengajuan disetujui Admin, akunmu otomatis memiliki akses ke Portal Organizer.
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 p-3 rounded-3 bg-light border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div class="small">
                <strong>Butuh bantuan lebih lanjut?</strong><br>
                <span class="text-muted">Hubungi tim kami setiap hari pukul 08:00 – 22:00 WIB.</span>
            </div>
            <a href="mailto:support@eventkuy.id" class="btn btn-ek-primary btn-sm px-3">
                <i class="bi bi-envelope me-1"></i>Email Support
            </a>
        </div>
    </div>
</div>
@endsection
