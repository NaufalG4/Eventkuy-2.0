@extends('layouts.admin')

@section('title', 'Kelola Kode Promo')
@section('page_title', 'Kelola Kode Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Kelola Kode Promo</h2>
        <p class="text-muted mb-0">Buat, aktifkan, atau hentikan voucher diskon. Setiap kode promo berlaku 1x per akun customer (buat kode baru agar customer bisa memakai promo lagi).</p>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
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

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle text-primary me-2"></i>Tambah Promo Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.promos.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="kode" class="form-label fw-semibold small">Kode Promo</label>
                        <input type="text" class="form-control text-uppercase" id="kode" name="kode"
                               value="{{ old('kode') }}" placeholder="Contoh: WEEKEND30" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold small">Deskripsi Singkat</label>
                        <input type="text" class="form-control" id="deskripsi" name="deskripsi"
                               value="{{ old('deskripsi') }}" placeholder="Diskon akhir pekan 30%" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tipe_diskon" class="form-label fw-semibold small">Tipe Diskon</label>
                            <select class="form-select" id="tipe_diskon" name="tipe_diskon" required>
                                <option value="persen" {{ old('tipe_diskon') === 'persen' ? 'selected' : '' }}>Persen (%)</option>
                                <option value="nominal" {{ old('tipe_diskon') === 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nilai_diskon" class="form-label fw-semibold small">Nilai Diskon</label>
                            <input type="number" class="form-control" id="nilai_diskon" name="nilai_diskon"
                                   value="{{ old('nilai_diskon') }}" min="1" placeholder="20 atau 25000" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kuota" class="form-label fw-semibold small">Kuota Pemakaian</label>
                            <input type="number" class="form-control" id="kuota" name="kuota"
                                   value="{{ old('kuota', 100) }}" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="berlaku_sampai" class="form-label fw-semibold small">Berlaku Sampai</label>
                            <input type="date" class="form-control" id="berlaku_sampai" name="berlaku_sampai"
                                   value="{{ old('berlaku_sampai') }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Kode Promo</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0">Daftar Kode Promo</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Diskon</th>
                            <th>Pemakaian</th>
                            <th>Berlaku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($promos as $promo)
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary">{{ $promo->kode }}</span>
                                    <small class="d-block text-muted">{{ $promo->deskripsi }}</small>
                                </td>
                                <td class="fw-semibold">
                                    {{ $promo->tipe_diskon === 'persen' ? $promo->nilai_diskon . '%' : 'Rp ' . number_format($promo->nilai_diskon, 0, ',', '.') }}
                                </td>
                                <td>{{ $promo->terpakai }} / {{ $promo->kuota }}</td>
                                <td class="small">
                                    {{ $promo->berlaku_sampai ? $promo->berlaku_sampai->format('d M Y') : 'Tanpa batas' }}
                                </td>
                                <td>
                                    <span class="badge {{ $promo->aktif ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $promo->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <form action="{{ route('admin.promos.toggle', $promo) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                {{ $promo->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST" onsubmit="return confirm('Hapus kode promo {{ $promo->kode }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada kode promo.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
