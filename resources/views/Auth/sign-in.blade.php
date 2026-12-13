@extends('layouts.auth')

@section('title', 'Masuk - EventKuy')

@section('content')
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="row w-100 shadow-lg rounded-4 overflow-hidden bg-white" style="max-width: 960px;">
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white"
             style="background: linear-gradient(135deg, #162238 0%, #5b1f49 55%, #e82868 100%);">
            <div>
                <a href="{{ route('customer.dashboard') }}" class="text-white text-decoration-none fw-bold fs-4">
                    <i class="bi bi-ticket-perforated-fill me-2"></i>EventKuy
                </a>
            </div>
            <div>
                <h2 class="fw-bold mb-3">Semua Tiket Event Favoritmu dalam Satu Tempat.</h2>
                <p class="opacity-75 mb-4">Pesan tiket konser, festival, dan seminar dengan cepat, aman, dan e-tiket langsung terbit.</p>
                <div class="d-flex flex-column gap-2 small">
                    <div><i class="bi bi-check-circle-fill me-2 text-warning"></i>E-Tiket &amp; QR Code instan</div>
                    <div><i class="bi bi-check-circle-fill me-2 text-warning"></i>Pembayaran mudah &amp; terverifikasi</div>
                    <div><i class="bi bi-check-circle-fill me-2 text-warning"></i>Kelola riwayat pesanan kapan saja</div>
                </div>
            </div>
            <div class="small opacity-75">&copy; 2026 EventKuy</div>
        </div>

        <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center">
            <div class="mb-4">
                <a href="{{ route('customer.dashboard') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
                <h3 class="fw-bold mt-2 mb-1">Selamat Datang Kembali</h3>
                <p class="text-muted small mb-0">Masuk ke akun EventKuy kamu untuk melanjutkan.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('signin.post') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                    <input type="email" class="form-control form-control-lg fs-6 @error('email') is-invalid @enderror"
                           id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input type="password" class="form-control form-control-lg fs-6 @error('password') is-invalid @enderror"
                           id="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-ek-primary btn-lg w-100 fs-6">Masuk Sekarang</button>
                <div class="text-center mt-4 small">
                    Belum punya akun? <a href="{{ route('signup') }}" class="fw-semibold text-decoration-none">Daftar Gratis</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
