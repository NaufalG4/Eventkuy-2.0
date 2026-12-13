@extends('layouts.customer')

@section('title', 'Eksplor Event - EventKuy')

@section('content')
<div class="container my-4 my-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <h2 class="fw-bold mb-1">Eksplor Event</h2>
            <p class="text-muted mb-0">Temukan konser, festival, seminar, dan pameran sesuai minatmu.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">
            Menampilkan {{ $events->count() }} event aktif
        </span>
    </div>

    {{-- QUICK CATEGORY PILLS --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('events.index', array_filter(['q' => $searchQuery, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
           class="ek-pill-link {{ $selectedCategory === '' ? 'active' : '' }}">
            <i class="bi bi-grid"></i>Semua
        </a>
        @foreach ($availableCategories as $catName)
            <a href="{{ route('events.index', array_filter(['q' => $searchQuery, 'kategori' => $catName, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
               class="ek-pill-link {{ $selectedCategory === $catName ? 'active' : '' }}">
                <i class="bi bi-tag"></i>{{ $catName }}
            </a>
        @endforeach
    </div>

    {{-- SEARCH & FILTER BAR --}}
    <div class="ek-card p-3 p-md-4 mb-4">
        <form action="{{ route('events.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-primary"></i></span>
                    <input type="text" name="q" class="form-control" value="{{ $searchQuery }}" placeholder="Cari nama event, kota, atau venue...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori Acara</option>
                    @foreach ($availableCategories as $catName)
                        <option value="{{ $catName }}" {{ $selectedCategory === $catName ? 'selected' : '' }}>
                            {{ $catName }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort" class="form-select">
                    <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Tanggal Terdekat</option>
                    <option value="termurah" {{ $sort === 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                    <option value="termahal" {{ $sort === 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-ek-primary w-100">Terapkan</button>
                @if ($searchQuery !== '' || $selectedCategory !== '' || $sort !== 'terbaru')
                    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if (session('error'))
        <div class="alert alert-warning">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        @forelse ($events as $event)
            @php $minPrice = $event->categories->min('harga'); @endphp
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <a href="{{ route('events.show', $event) }}" class="ek-card ek-event-card d-flex flex-column text-decoration-none text-dark h-100">
                    <div class="ek-event-thumb">
                        <img src="{{ $event->banner_url }}" alt="{{ $event->judul }}">
                        <span class="ek-date-badge">{{ $event->tanggal_event->format('d M Y') }}</span>
                        <span class="ek-badge-cat">{{ $event->kategori_event }}</span>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold mb-1">{{ $event->judul }}</h6>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $event->venue }}
                        </p>
                        <div class="mb-3 d-flex flex-wrap gap-1">
                            @foreach ($event->categories as $cat)
                                <span class="badge bg-light text-dark border">{{ $cat->nama_kategori }}</span>
                            @endforeach
                        </div>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Mulai dari</small>
                                <span class="ek-price">
                                    {{ $minPrice ? 'Rp ' . number_format($minPrice, 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Lihat</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="ek-card text-center py-5">
                    <i class="bi bi-calendar-x fs-1 text-muted mb-2 d-block"></i>
                    <h5 class="fw-bold">Event tidak ditemukan</h5>
                    <p class="text-muted mb-3">Coba ubah kata kunci atau filter kategori acaramu.</p>
                    <a href="{{ route('events.index') }}" class="btn btn-ek-primary">Reset Pencarian</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
