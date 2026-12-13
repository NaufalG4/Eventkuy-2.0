@extends('layouts.customer')

@section('title', 'EventKuy - Tiket Konser, Festival & Event Terlengkap')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/kenwheeler/slick@v2.0.1/slick/slick.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/kenwheeler/slick@v2.0.1/slick/slick-theme.css">
<style>
    .slick-slide { margin: 0 10px; }
    .slick-list { margin: 0 -10px; padding: 8px 0; }
    .slick-prev::before, .slick-next::before { color: var(--ek-navy); font-size: 1.9rem; }
    .slick-prev, .slick-next { width: 2.2rem; height: 2.2rem; z-index: 3; }
    .slick-prev { left: -10px; }
    .slick-next { right: -10px; }
</style>
@endpush

@section('content')
    {{-- HERO BANNER --}}
    <section class="ek-hero">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <span class="badge bg-light text-primary rounded-pill px-3 py-2 mb-3 fw-bold">
                        <i class="bi bi-stars me-1"></i>Platform Ticketing Terpercaya
                    </span>
                    <h1 class="fw-bolder display-6 mb-3">Temukan &amp; Pesan Tiket Event Seru Tanpa Ribet.</h1>
                    <p class="opacity-75 mb-4">Konser musik, festival budaya, hingga seminar teknologi—semuanya dengan e-tiket instan dan pembayaran aman.</p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ route('events.index') }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3">
                            <i class="bi bi-compass me-1"></i>Eksplor Semua Event
                        </a>
                        @guest
                            <a href="{{ route('signup') }}" class="btn btn-outline-light fw-semibold px-4 py-2 rounded-3">Daftar Gratis</a>
                        @endguest
                    </div>
                    <div class="d-flex flex-wrap gap-3 small opacity-75">
                        <span><i class="bi bi-check-circle-fill me-1"></i>E-Tiket Instan</span>
                        <span><i class="bi bi-shield-check me-1"></i>Event Terverifikasi</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div id="heroCarousel" class="carousel slide ek-hero-carousel shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @forelse ($recommendedEvents->take(3) as $index => $slide)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <a href="{{ route('events.show', $slide) }}" class="d-block position-relative text-white">
                                        <img src="{{ $slide->banner_url }}" class="d-block w-100" alt="{{ $slide->judul }}">
                                        <div class="position-absolute bottom-0 start-0 end-0 p-4"
                                             style="background: linear-gradient(transparent, rgba(22,34,56,0.88));">
                                            <span class="badge bg-primary me-1">{{ $slide->kategori_event }}</span>
                                            <span class="badge bg-light text-dark mb-1">{{ $slide->tanggal_event->format('d M Y') }}</span>
                                            <h5 class="fw-bold mb-0">{{ $slide->judul }}</h5>
                                            <small class="opacity-75"><i class="bi bi-geo-alt me-1"></i>{{ $slide->venue }}</small>
                                        </div>
                                    </a>
                                </div>
                            @empty
                                <div class="carousel-item active">
                                    <img src="https://assets.loket.com/images/ss/1793172547_WZh70P.jpg" class="d-block w-100" alt="EventKuy">
                                </div>
                            @endforelse
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FLOATING SEARCH WIDGET --}}
    <div class="container">
        <div class="ek-floating-search">
            <form action="{{ route('events.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Event atau Kota</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-primary"></i></span>
                        <input type="text" name="q" class="form-control border-start-0" placeholder="Konser, festival, Jakarta, Bandung...">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Kategori Acara</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach (['Konser Musik', 'Festival', 'Seminar & Tech', 'Seni & Pameran', 'Olahraga & Hiburan'] as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="terbaru">Terdekat</option>
                        <option value="termurah">Termurah</option>
                        <option value="termahal">Termahal</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-ek-primary w-100 py-2">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- QUICK CATEGORY ICON STRIP --}}
    <section class="container mt-4 pt-2">
        @php
            $categoryTiles = [
                ['label' => 'Semua Event', 'value' => '', 'icon' => 'bi-grid-fill'],
                ['label' => 'Konser Musik', 'value' => 'Konser Musik', 'icon' => 'bi-music-note-beamed'],
                ['label' => 'Festival', 'value' => 'Festival', 'icon' => 'bi-stars'],
                ['label' => 'Seminar & Tech', 'value' => 'Seminar & Tech', 'icon' => 'bi-laptop'],
                ['label' => 'Seni & Pameran', 'value' => 'Seni & Pameran', 'icon' => 'bi-palette-fill'],
                ['label' => 'Olahraga', 'value' => 'Olahraga & Hiburan', 'icon' => 'bi-trophy-fill'],
            ];
        @endphp
        <div class="row g-2 g-md-3">
            @foreach ($categoryTiles as $tile)
                <div class="col-4 col-md-2">
                    <a href="{{ $tile['value'] ? route('events.index', ['kategori' => $tile['value']]) : route('events.index') }}"
                       class="ek-category-tile {{ $tile['value'] === '' ? 'active' : '' }}">
                        <div class="ek-cat-icon"><i class="bi {{ $tile['icon'] }}"></i></div>
                        <span>{{ $tile['label'] }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- PROMO & KOLEKSI SPESIAL --}}
    <section class="container mt-4 pt-2">
        <div class="row g-3">
            <div class="col-md-6">
                <a href="{{ route('events.index', ['sort' => 'termurah']) }}" class="ek-card p-4 d-flex align-items-center justify-content-between text-decoration-none text-dark h-100"
                   style="background: linear-gradient(120deg, #fde8ef 0%, #ffffff 75%);">
                    <div>
                        <span class="badge bg-primary rounded-pill mb-2">Hemat &amp; Populer</span>
                        <h5 class="fw-bold mb-1">Tiket Mulai dari Rp 85.000</h5>
                        <p class="text-muted small mb-0">Temukan event seru dengan harga paling terjangkau minggu ini.</p>
                    </div>
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center flex-shrink-0 ms-3" style="width: 52px; height: 52px; color: var(--ek-primary);">
                        <i class="bi bi-tag-fill fs-4"></i>
                    </div>
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('events.index', ['sort' => 'terbaru']) }}" class="ek-card p-4 d-flex align-items-center justify-content-between text-decoration-none text-dark h-100"
                   style="background: linear-gradient(120deg, #eef2ff 0%, #ffffff 75%);">
                    <div>
                        <span class="badge bg-dark rounded-pill mb-2">Segera Hadir</span>
                        <h5 class="fw-bold mb-1">Kalender Event Terdekat</h5>
                        <p class="text-muted small mb-0">Jangan lewatkan konser, lari malam, dan festival bulan ini.</p>
                    </div>
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center flex-shrink-0 ms-3" style="width: 52px; height: 52px; color: var(--ek-navy);">
                        <i class="bi bi-calendar-check-fill fs-4"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- RECOMMENDED EVENTS --}}
    <section class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-0">Rekomendasi Pilihan</h3>
                <small class="text-muted">Event paling diminati minggu ini</small>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="recommended-event-carousel">
            @foreach ($recommendedEvents as $event)
                @php $minPrice = $event->categories->min('harga'); @endphp
                <div>
                    <a href="{{ route('events.show', $event) }}" class="ek-card ek-event-card d-block text-decoration-none text-dark h-100">
                        <div class="ek-event-thumb">
                            <img src="{{ $event->banner_url }}" alt="{{ $event->judul }}">
                            <span class="ek-date-badge">{{ $event->tanggal_event->format('d M Y') }}</span>
                            <span class="ek-badge-cat">{{ $event->kategori_event }}</span>
                        </div>
                        <div class="p-3">
                            <h6 class="fw-bold text-truncate mb-1">{{ $event->judul }}</h6>
                            <p class="text-muted small text-truncate mb-2">
                                <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $event->venue }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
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
            @endforeach
        </div>
    </section>

    {{-- JELAJAH BERDASARKAN KOTA --}}
    <section class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-0">Jelajah Kota Populer</h3>
                <small class="text-muted">Cari keseruan di kota tujuanmu</small>
            </div>
        </div>
        @php
            $cities = [
                ['name' => 'Jakarta', 'sub' => 'Konser & Festival Besar', 'icon' => 'bi-buildings'],
                ['name' => 'Bandung', 'sub' => 'Kreatif & Tech Summit', 'icon' => 'bi-cup-hot'],
                ['name' => 'Surabaya', 'sub' => 'Sport & Night Run', 'icon' => 'bi-lightning'],
                ['name' => 'Yogyakarta', 'sub' => 'Budaya & Pameran', 'icon' => 'bi-brightness-high'],
                ['name' => 'Bali', 'sub' => 'Expo & Hiburan', 'icon' => 'bi-sun'],
            ];
        @endphp
        <div class="row g-3">
            @foreach ($cities as $city)
                <div class="col-6 col-md">
                    <a href="{{ route('events.index', ['q' => $city['name']]) }}" class="ek-card p-3 d-block text-decoration-none text-dark h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 42px; height: 42px; background: var(--ek-primary-soft); color: var(--ek-primary);">
                                <i class="bi {{ $city['icon'] }} fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="fw-bold text-truncate">{{ $city['name'] }}</div>
                                <small class="text-muted d-block text-truncate" style="font-size: 0.74rem;">{{ $city['sub'] }}</small>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- NEAREST EVENTS --}}
    <section class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-0">Segera Berlangsung</h3>
                <small class="text-muted">Jangan sampai kehabisan tiketnya</small>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                Eksplor Event <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="event-terdekat-carousel">
            @foreach ($nearestEvents as $event)
                @php $minPrice = $event->categories->min('harga'); @endphp
                <div>
                    <a href="{{ route('events.show', $event) }}" class="ek-card ek-event-card d-block text-decoration-none text-dark h-100">
                        <div class="ek-event-thumb">
                            <img src="{{ $event->banner_url }}" alt="{{ $event->judul }}">
                            <span class="ek-date-badge">{{ $event->tanggal_event->format('d M Y') }}</span>
                            <span class="ek-badge-cat">{{ $event->kategori_event }}</span>
                        </div>
                        <div class="p-3">
                            <h6 class="fw-bold text-truncate mb-1">{{ $event->judul }}</h6>
                            <p class="text-muted small text-truncate mb-2">
                                <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $event->venue }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.72rem;">Mulai dari</small>
                                    <span class="ek-price">
                                        {{ $minPrice ? 'Rp ' . number_format($minPrice, 0, ',', '.') : 'Gratis' }}
                                    </span>
                                </div>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Pesan</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- PARTNER / ORGANIZER BANNER --}}
    <section class="container my-5">
        <div class="ek-partner-banner p-4 p-md-5 shadow-sm">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-light text-primary rounded-pill px-3 py-2 mb-2 fw-bold">Untuk Penyelenggara Event</span>
                    <h3 class="fw-bold mb-2">Punya Event Sendiri? Kelola &amp; Jual Tiketmu di EventKuy!</h3>
                    <p class="opacity-75 mb-0">Dapatkan dashboard penjualan real-time, manajemen kuota kategori tiket, hingga validasi QR Code peserta di pintu masuk.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    @auth
                        @if (auth()->user()->role_pengguna === 'Customer')
                            <a href="{{ route('customer.organizer.request') }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3">
                                <i class="bi bi-briefcase me-1"></i>Ajukan Jadi Organizer
                            </a>
                        @elseif (auth()->user()->role_pengguna === 'Organizer')
                            <a href="{{ route('organizer.dashboard') }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3">
                                <i class="bi bi-speedometer2 me-1"></i>Buka Dashboard Organizer
                            </a>
                        @else
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3">
                                <i class="bi bi-shield-lock me-1"></i>Dashboard Admin
                            </a>
                        @endif
                    @else
                        <a href="{{ route('signup') }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3">
                            <i class="bi bi-person-plus me-1"></i>Daftar &amp; Mulai Sekarang
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- TRUST STRIP --}}
    <section class="container my-5">
        <div class="ek-card p-4">
            <div class="row g-4 text-center text-md-start align-items-center">
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle text-primary rounded-4 p-3 fs-3"><i class="bi bi-lightning-charge-fill"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">E-Tiket Langsung Terbit</h6>
                        <small class="text-muted">QR Code tiket langsung aktif begitu pembayaran selesai.</small>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-4 p-3 fs-3"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Penyelenggara Terverifikasi</h6>
                        <small class="text-muted">Setiap event dan organizer melewati moderasi Admin.</small>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning rounded-4 p-3 fs-3"><i class="bi bi-credit-card-2-front-fill"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Beragam Metode Bayar</h6>
                        <small class="text-muted">Transfer Bank, QRIS, hingga Virtual Account.</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- POPUP SPOTLIGHT PROMO / EVENT TERATAS --}}
    @if ($recommendedEvents->isNotEmpty())
        @php
            $topEvent = $recommendedEvents->first();
            $topMinPrice = $topEvent->categories->min('harga');
        @endphp
        <div class="modal fade" id="promoSpotlightModal" tabindex="-1" aria-labelledby="promoSpotlightLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                    <div class="position-relative">
                        <img src="{{ $topEvent->banner_url }}" class="w-100" style="height: 220px; object-fit: cover;" alt="{{ $topEvent->judul }}">
                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 bg-dark bg-opacity-50 rounded-circle p-2"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        <span class="badge bg-primary position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                            <i class="bi bi-fire me-1"></i>Event Teratas &amp; Promo
                        </span>
                    </div>
                    <div class="modal-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary-subtle text-primary">{{ $topEvent->kategori_event }}</span>
                            <small class="text-muted"><i class="bi bi-calendar-event me-1"></i>{{ $topEvent->tanggal_event->format('d M Y') }}</small>
                        </div>
                        <h4 class="fw-bold mb-1" id="promoSpotlightLabel">{{ $topEvent->judul }}</h4>
                        <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $topEvent->venue }}</p>
                        <div class="p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center" style="background: var(--ek-primary-soft);">
                            <div>
                                <small class="text-muted d-block">Harga Tiket Mulai Dari</small>
                                <span class="ek-price fs-5">{{ $topMinPrice ? 'Rp ' . number_format($topMinPrice, 0, ',', '.') : 'Gratis' }}</span>
                            </div>
                            <span class="badge bg-white text-primary border px-3 py-2">Kuota Terbatas!</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('events.show', $topEvent) }}" class="btn btn-ek-primary flex-grow-1 py-2">
                                <i class="bi bi-ticket-perforated me-1"></i>Pesan Tiket Sekarang
                            </a>
                            <button type="button" class="btn btn-outline-secondary py-2 px-3" data-bs-dismiss="modal">Nanti Saja</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-4.0.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/kenwheeler/slick@v2.0.1/slick/slick.min.js"></script>
<script>
    $(function () {
        const slickConfig = {
            dots: false,
            arrows: true,
            slidesToShow: 4,
            infinite: false,
            responsive: [
                { breakpoint: 1024, settings: { slidesToShow: 3 } },
                { breakpoint: 768, settings: { slidesToShow: 1 } },
            ]
        };
        $('.recommended-event-carousel').slick(slickConfig);
        $('.event-terdekat-carousel').slick(slickConfig);
    });

    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('promoSpotlightModal');
        const promoKey = 'ek_promo_seen_{{ auth()->id() ?? 'guest' }}';
        const justLoggedIn = {{ session('just_logged_in') ? 'true' : 'false' }};
        if (modalEl && (justLoggedIn || !sessionStorage.getItem(promoKey))) {
            const modal = new bootstrap.Modal(modalEl);
            setTimeout(() => {
                modal.show();
                sessionStorage.setItem(promoKey, '1');
            }, 450);
        }
    });
</script>
@endpush
