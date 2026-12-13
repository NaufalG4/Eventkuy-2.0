@extends('layouts.organizer')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <h2 class="mb-0">Kelola Kategori Tiket</h2>
    <div class="d-flex flex-wrap gap-2">
        <form action="{{ route('organizer.categories') }}" method="GET">
            <select name="event_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Event</option>
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}" {{ (string) $selectedEventId === (string) $ev->id ? 'selected' : '' }}>
                        {{ $ev->judul }}
                    </option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('organizer.quotas') }}" class="btn btn-outline-secondary">Lihat Kuota</a>
        <a href="{{ route('organizer.categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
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

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Event</th>
                    <th>Nama Kategori</th>
                    <th>Harga</th>
                    <th>Kuota</th>
                    <th>Terjual</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->event->judul }}</td>
                        <td>
                            <div class="fw-semibold">{{ $category->nama_kategori }}</div>
                            @if ($category->deskripsi_benefit)
                                <small class="text-muted">{{ Str::limit($category->deskripsi_benefit, 50) }}</small>
                            @endif
                        </td>
                        <td>Rp {{ number_format($category->harga, 0, ',', '.') }}</td>
                        <td>{{ $category->kuota }}</td>
                        <td>{{ $category->terjual }}</td>
                        <td>
                            <span class="badge {{ $category->status_kategori === 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $category->status_kategori }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal" data-bs-target="#editCatModal{{ $category->id }}">
                                    Edit
                                </button>
                                @if ($category->terjual == 0)
                                    <form action="{{ route('organizer.categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Hapus kategori {{ addslashes($category->nama_kategori) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Sudah ada tiket terjual">Hapus</button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Edit Kategori --}}
                    <div class="modal fade" id="editCatModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Kategori: {{ $category->nama_kategori }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('organizer.categories.update', $category) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" class="form-control" value="{{ $category->nama_kategori }}" required>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label fw-semibold small">Harga (Rp)</label>
                                                <input type="number" name="harga" class="form-control" min="0" value="{{ $category->harga }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label fw-semibold small">Kuota (min {{ max(1, $category->terjual) }})</label>
                                                <input type="number" name="kuota" class="form-control" min="{{ max(1, $category->terjual) }}" value="{{ $category->kuota }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Status</label>
                                            <select name="status_kategori" class="form-select" required>
                                                <option value="Tersedia" {{ $category->status_kategori === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                <option value="Habis" {{ $category->status_kategori === 'Habis' ? 'selected' : '' }}>Habis</option>
                                                <option value="Ditutup" {{ $category->status_kategori === 'Ditutup' ? 'selected' : '' }}>Ditutup</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-semibold small">Deskripsi / Benefit</label>
                                            <textarea name="deskripsi_benefit" class="form-control" rows="2">{{ $category->deskripsi_benefit }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada kategori tiket.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
