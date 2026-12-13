@extends('layouts.organizer')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="mb-0">Tambah Kategori Tiket</h2>
    <a href="{{ route('organizer.categories') }}" class="btn btn-secondary">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('organizer.categories.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="event_id" class="form-label fw-semibold">Pilih Event</label>
                <select class="form-select" id="event_id" name="event_id" required>
                    <option value="" selected disabled>Pilih Event...</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>{{ $event->judul }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori</label>
                <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Contoh: VIP / Reguler" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="harga" class="form-label fw-semibold">Harga Tiket (Rp)</label>
                    <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga') }}" min="0" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kuota" class="form-label fw-semibold">Kuota</label>
                    <input type="number" class="form-control" id="kuota" name="kuota" value="{{ old('kuota') }}" min="1" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="deskripsi_benefit" class="form-label fw-semibold">Benefit / Deskripsi</label>
                <textarea class="form-control" id="deskripsi_benefit" name="deskripsi_benefit" rows="3">{{ old('deskripsi_benefit') }}</textarea>
            </div>
            <div class="mb-4">
                <label for="status_kategori" class="form-label fw-semibold">Status</label>
                <select class="form-select" id="status_kategori" name="status_kategori" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Ditutup">Ditutup</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan Kategori</button>
        </form>
    </div>
</div>
@endsection
