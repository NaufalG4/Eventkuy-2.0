@extends('layouts.customer')

@section('title', 'Syarat & Ketentuan - EventKuy')

@section('content')
<div class="container my-5" style="max-width: 860px;">
    <div class="ek-card p-4 p-md-5">
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">Informasi Resmi</span>
        <h2 class="fw-bold mb-3">Syarat &amp; Ketentuan Penggunaan EventKuy</h2>
        <p class="text-muted small mb-4">Terakhir diperbarui: Desember 2026</p>

        <h6 class="fw-bold">1. Pemesanan &amp; Data Pemesan</h6>
        <p class="small text-muted mb-3">
            Setiap pemesanan tiket wajib menggunakan data identitas yang valid (Nama Lengkap, Email aktif, No. Handphone, dan Nomor Identitas KTP/SIM/Kartu Pelajar). E-tiket akan diterbitkan atas nama pemesan dan dapat dicocokkan oleh petugas penyelenggara di lokasi acara.
        </p>

        <h6 class="fw-bold">2. Pembayaran &amp; Kode Promo</h6>
        <p class="small text-muted mb-3">
            Pembayaran dapat dilakukan melalui Transfer Bank, QRIS, atau Virtual Account. Kode promo berlaku sesuai kuota dan masa berlaku yang ditentukan, serta tidak dapat digabungkan dalam satu transaksi.
        </p>

        <h6 class="fw-bold">3. Penggunaan E-Tiket &amp; Validasi QR</h6>
        <p class="small text-muted mb-3">
            Setiap kode tiket unik hanya berlaku untuk satu kali pemindaian masuk. Tiket yang sudah berstatus <strong>Sudah Digunakan</strong> tidak dapat dipakai kembali atau diajukan pengembalian dana.
        </p>

        <h6 class="fw-bold">4. Kebijakan Pembatalan &amp; Refund</h6>
        <p class="small text-muted mb-0">
            Pesanan berstatus <em>Belum Bayar</em> dapat dibatalkan langsung oleh pembeli. Pesanan berstatus <em>Sudah Bayar</em> dapat diajukan refund melalui halaman Riwayat Pesanan selama seluruh tiket masih berstatus <em>Aktif</em>, dan akan diproses setelah verifikasi Admin.
        </p>
    </div>
</div>
@endsection
