@extends('layouts.auth')

@section('title', 'Daftar - EventKuy')

@section('content')
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="row w-100 shadow-lg rounded-4 overflow-hidden bg-white" style="max-width: 1020px;">
        <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-5 text-white"
             style="background: linear-gradient(135deg, #162238 0%, #5b1f49 55%, #e82868 100%);">
            <div>
                <a href="{{ route('customer.dashboard') }}" class="text-white text-decoration-none fw-bold fs-4">
                    <i class="bi bi-ticket-perforated-fill me-2"></i>EventKuy
                </a>
            </div>
            <div>
                <h2 class="fw-bold mb-3">Mulai Pengalaman Event Terbaikmu.</h2>
                <p class="opacity-75 mb-4">Daftar sekali dan data dirimu otomatis terisi saat memesan tiket acara favoritmu.</p>
                <div class="p-3 rounded-3 bg-white bg-opacity-10 small">
                    <i class="bi bi-shield-check me-2 text-warning"></i>
                    Akun baru otomatis terdaftar sebagai <strong>Customer</strong>. Ingin membuat event? Ajukan menjadi <strong>Organizer</strong> langsung dari menu akunmu.
                </div>
            </div>
            <div class="small opacity-75">&copy; 2026 EventKuy</div>
        </div>

        <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
            <div class="mb-3">
                <a href="{{ route('customer.dashboard') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
                <h3 class="fw-bold mt-2 mb-1">Buat Akun EventKuy</h3>
                <p class="text-muted small mb-0">Lengkapi data diri agar pemesanan tiket lebih cepat dan otomatis terisi.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('signup.post') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="nama" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_hp" class="form-label fw-semibold small">No. Handphone</label>
                        <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                               id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nomor_identitas" class="form-label fw-semibold small">Nomor Identitas (KTP/SIM/Pelajar)</label>
                        <input type="text" class="form-control @error('nomor_identitas') is-invalid @enderror"
                               id="nomor_identitas" name="nomor_identitas" value="{{ old('nomor_identitas') }}" placeholder="Masukkan nomor identitas" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_lahir" class="form-label fw-semibold small">Tanggal Lahir</label>
                        <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold small d-block">Jenis Kelamin</label>
                        <div class="form-check form-check-inline mt-2">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_laki" value="laki-laki" {{ old('jenis_kelamin') === 'laki-laki' ? 'checked' : '' }} required>
                            <label class="form-check-label small" for="jk_laki">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline mt-2">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_perempuan" value="perempuan" {{ old('jenis_kelamin') === 'perempuan' ? 'checked' : '' }} required>
                            <label class="form-check-label small" for="jk_perempuan">Perempuan</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-semibold small">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" placeholder="Min. 8 karakter" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="confirm_password" class="form-label fw-semibold small">Konfirmasi Password</label>
                        <input type="password" class="form-control @error('confirm_password') is-invalid @enderror"
                               id="confirm_password" name="confirm_password" placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-ek-primary btn-lg w-100 fs-6">Daftar &amp; Masuk Sekarang</button>
                <div class="text-center mt-3 small">
                    Sudah punya akun? <a href="{{ route('signin') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
