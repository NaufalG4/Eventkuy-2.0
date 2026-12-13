@extends('layouts.organizer')

@section('title', 'Tambah Event')
@section('page_title', 'Tambah Event')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="mb-0">Tambah Event</h2>
    <a href="{{ route('organizer.events') }}" class="btn btn-secondary">Kembali</a>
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
        <form action="{{ route('organizer.events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Event</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Judul Event" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="kategori_event" class="form-label fw-semibold">Kategori Event</label>
                    <select class="form-select" id="kategori_event" name="kategori_event" required>
                        @foreach (['Konser Musik', 'Festival', 'Seminar & Tech', 'Seni & Pameran', 'Olahraga & Hiburan'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori_event') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label fw-semibold">Deskripsi Event</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="venue" class="form-label fw-semibold">Venue</label>
                <input type="text" class="form-control" id="venue" name="venue" value="{{ old('venue') }}" placeholder="Venue Event" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tanggal_event" class="form-label fw-semibold">Tanggal Event</label>
                    <input type="date" class="form-control" id="tanggal_event" name="tanggal_event" value="{{ old('tanggal_event') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="waktu_mulai" class="form-label fw-semibold">Waktu</label>
                    <input type="text" class="form-control" id="waktu_mulai" name="waktu_mulai" value="{{ old('waktu_mulai', '19:00 - 22:00 WIB') }}">
                </div>
            </div>
            <div class="mb-3">
                <label for="banner" class="form-label fw-semibold">Upload Banner (opsional)</label>
                <input type="file" class="form-control" id="banner" name="banner" accept="image/*">
            </div>
            <div class="mb-3">
                <label for="banner_url" class="form-label fw-semibold">Atau URL Banner (opsional)</label>
                <input type="url" class="form-control" id="banner_url" name="banner_url" value="{{ old('banner_url') }}" placeholder="https://...">
            </div>
            <div class="mb-4">
                <label for="status_event" class="form-label fw-semibold">Status Pengajuan</label>
                <select class="form-select" id="status_event" name="status_event" required>
                    <option value="Menunggu Moderasi" {{ old('status_event') === 'Menunggu Moderasi' ? 'selected' : '' }}>Kirim untuk Moderasi Admin</option>
                    <option value="Draft" {{ old('status_event') === 'Draft' ? 'selected' : '' }}>Simpan sebagai Draft</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Kirim Pengajuan Event</button>
        </form>
    </div>
</div>
@endsection
