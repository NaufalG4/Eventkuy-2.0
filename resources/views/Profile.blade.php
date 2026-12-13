@extends('layouts.customer')

@section('title', 'Profil Saya - EventKuy')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm text-center p-4">
                <div class="mx-auto mb-3 bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 84px; height: 84px;">
                    <i class="bi bi-person-fill fs-1"></i>
                </div>
                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <div class="mb-3">
                    <span class="badge bg-primary">{{ $user->role_pengguna }}</span>
                    <span class="badge {{ $user->status_akun === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">{{ $user->status_akun }}</span>
                </div>

                @if ($user->role_pengguna === 'Customer')
                    <hr>
                    <a href="{{ route('customer.history') }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                        <i class="bi bi-ticket-perforated me-1"></i>Riwayat &amp; Tiket Saya
                    </a>
                    <a href="{{ route('customer.organizer.request') }}" class="btn btn-outline-dark btn-sm w-100">
                        <i class="bi bi-briefcase me-1"></i>
                        @if ($user->organizer_request_status === 'pending')
                            Status Pengajuan Organizer (Pending)
                        @else
                            Ajukan Jadi Organizer
                        @endif
                    </a>
                @elseif ($user->role_pengguna === 'Organizer')
                    <hr>
                    <a href="{{ route('organizer.dashboard') }}" class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-speedometer2 me-1"></i>Ke Dashboard Organizer
                    </a>
                @elseif ($user->role_pengguna === 'Admin')
                    <hr>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-shield-lock me-1"></i>Ke Dashboard Admin
                    </a>
                @endif
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="fw-bold mb-0">Edit Profil &amp; Data Pemesan</h4>
                </div>
                <div class="card-body p-4">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nomor_identitas" class="form-label fw-semibold">Nomor Identitas (KTP/SIM/Kartu Pelajar)</label>
                            <input type="text" class="form-control" id="nomor_identitas" name="nomor_identitas" value="{{ old('nomor_identitas', $user->nomor_identitas) }}" placeholder="Masukkan nomor identitas">
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($user->tanggal_lahir)->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold d-block">Jenis Kelamin</label>
                                @php $gender = old('jenis_kelamin', $user->jenis_kelamin); @endphp
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="profil_laki" value="laki-laki" {{ $gender === 'laki-laki' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="profil_laki">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="profil_perempuan" value="perempuan" {{ $gender === 'perempuan' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="profil_perempuan">Perempuan</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold mb-3">Ubah Password (Opsional)</h6>

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Minimal 8 karakter">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan Profil</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
