<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EventKuy')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/eventkuy.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg ek-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('customer.dashboard') }}">
                <img src="/img/EventKuy-Logo.png" height="42" width="auto" alt="EventKuy Logo">
            </a>

            <div class="d-flex align-items-center gap-2 ms-auto order-lg-3">
                @guest
                    <a class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" href="{{ route('signin') }}">Masuk</a>
                    <a class="btn btn-ek-primary btn-sm rounded-pill px-3" href="{{ route('signup') }}">Daftar</a>
                @endguest

                <button class="btn btn-light border rounded-pill px-3 d-flex align-items-center gap-2" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#userMenuDrawer"
                        aria-controls="userMenuDrawer" aria-label="Menu Pengguna">
                    <i class="bi bi-list fs-5"></i>
                    @auth
                        <span class="d-none d-md-inline small fw-semibold">{{ auth()->user()->name }}</span>
                    @endauth
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active fw-bold text-primary' : '' }}" href="{{ route('customer.dashboard') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('events.index') ? 'active fw-bold text-primary' : '' }}" href="{{ route('events.index') }}">Eksplor Event</a>
                    </li>
                    @auth
                        @if (auth()->user()->role_pengguna === 'Customer')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.history') ? 'active fw-bold text-primary' : '' }}" href="{{ route('customer.history') }}">Tiket Saya</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <form class="ek-search-pill d-flex align-items-center me-lg-3" role="search" action="{{ route('events.index') }}" method="GET">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input class="form-control form-control-sm" type="search" name="q" value="{{ request('q') }}" placeholder="Cari konser, festival, kota..." aria-label="Search">
                </form>
            </div>
        </div>
    </nav>

    {{-- OFFCANVAS MENU (3 GARIS) --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="userMenuDrawer" aria-labelledby="userMenuDrawerLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="userMenuDrawerLabel">Akun &amp; Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            @auth
                <div class="d-flex align-items-center gap-3 p-3 rounded-4 mb-3" style="background: linear-gradient(135deg, #fde8ef, #fcf9fa); border: 1px solid #f7c6d7;">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-person-fill fs-4"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold text-truncate">{{ auth()->user()->name }}</div>
                        <small class="text-muted d-block text-truncate">{{ auth()->user()->email }}</small>
                        <span class="badge bg-primary mt-1">{{ auth()->user()->role_pengguna }}</span>
                    </div>
                </div>

                <div class="list-group list-group-flush mb-auto">
                    <a href="{{ route('profile.show') }}" class="list-group-item list-group-item-action py-3 rounded-3 mb-1 border-0 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear me-2"></i>Lihat &amp; Edit Profil
                    </a>
                    <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action py-3 rounded-3 mb-1 border-0 {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house me-2"></i>Beranda
                    </a>
                    <a href="{{ route('events.index') }}" class="list-group-item list-group-item-action py-3 rounded-3 mb-1 border-0 {{ request()->routeIs('events.index') ? 'active' : '' }}">
                        <i class="bi bi-compass me-2"></i>Eksplor Event
                    </a>

                    @if (auth()->user()->role_pengguna === 'Customer')
                        <a href="{{ route('customer.history') }}" class="list-group-item list-group-item-action py-3 rounded-3 mb-1 border-0 {{ request()->routeIs('customer.history') ? 'active' : '' }}">
                            <i class="bi bi-ticket-perforated me-2"></i>Riwayat Pesanan &amp; Tiket
                        </a>
                        <a href="{{ route('customer.organizer.request') }}" class="list-group-item list-group-item-action py-3 rounded-3 mb-1 border-0 d-flex justify-content-between align-items-center {{ request()->routeIs('customer.organizer.request') ? 'active' : '' }}">
                            <span><i class="bi bi-briefcase me-2"></i>Jadi Organizer</span>
                            @if (auth()->user()->organizer_request_status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </a>
                    @elseif (auth()->user()->role_pengguna === 'Organizer')
                        <a href="{{ route('organizer.dashboard') }}" class="list-group-item list-group-item-action py-3 rounded-3 mb-1 border-0">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard Organizer
                        </a>
                    @elseif (auth()->user()->role_pengguna === 'Admin')
                        <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action py-3 rounded-3 mb-1 border-0">
                            <i class="bi bi-shield-lock me-2"></i>Dashboard Admin
                        </a>
                    @endif
                </div>

                <hr>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </button>
                </form>
            @else
                <p class="text-muted">Masuk atau daftar untuk memesan tiket event favoritmu secara instan.</p>
                <div class="d-grid gap-2 mb-4">
                    <a href="{{ route('signin') }}" class="btn btn-ek-primary">Masuk</a>
                    <a href="{{ route('signup') }}" class="btn btn-outline-primary">Daftar Akun Baru</a>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action py-3 border-0">
                        <i class="bi bi-house me-2"></i>Beranda
                    </a>
                    <a href="{{ route('events.index') }}" class="list-group-item list-group-item-action py-3 border-0">
                        <i class="bi bi-compass me-2"></i>Eksplor Event
                    </a>
                </div>
            @endauth
        </div>
    </div>

    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="ek-footer py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-inline-block bg-white rounded-3 px-2 py-1 mb-3">
                        <img src="/img/EventKuy-Logo.png" height="34" width="auto" alt="EventKuy Logo">
                    </div>
                    <p class="small mb-3">Platform pembelian tiket konser, festival, seminar, pameran, dan event olahraga terpercaya dengan e-tiket instan dan pembayaran aman.</p>
                    <div class="small mb-3">
                        <div class="mb-1"><i class="bi bi-envelope me-2 text-primary"></i><a href="mailto:support@eventkuy.id" class="text-reset">support@eventkuy.id</a></div>
                        <div class="mb-1"><i class="bi bi-headset me-2 text-primary"></i>Layanan Pelanggan: 08:00 – 22:00 WIB</div>
                        <div><i class="bi bi-geo-alt me-2 text-primary"></i>Jakarta Selatan, Indonesia</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" aria-label="Instagram" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.tiktok.com" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" aria-label="TikTok" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-tiktok"></i></a>
                        <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" aria-label="YouTube" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-youtube"></i></a>
                        <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" aria-label="Twitter" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="text-white fw-bold mb-3">Jelajahi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('customer.dashboard') }}">Beranda</a></li>
                        <li><a href="{{ route('events.index') }}">Eksplor Event</a></li>
                        @auth
                            <li><a href="{{ route('profile.show') }}">Profil Saya</a></li>
                            @if (auth()->user()->role_pengguna === 'Customer')
                                <li><a href="{{ route('customer.history') }}">Tiket &amp; Pesanan</a></li>
                                <li><a href="{{ route('customer.organizer.request') }}">Jadi Organizer</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('signin') }}">Masuk Akun</a></li>
                            <li><a href="{{ route('signup') }}">Daftar Gratis</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 col-6">
                    <h6 class="text-white fw-bold mb-3">Kategori Event</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('events.index', ['kategori' => 'Konser Musik']) }}">Konser Musik</a></li>
                        <li><a href="{{ route('events.index', ['kategori' => 'Festival']) }}">Festival</a></li>
                        <li><a href="{{ route('events.index', ['kategori' => 'Seminar & Tech']) }}">Seminar &amp; Tech</a></li>
                        <li><a href="{{ route('events.index', ['kategori' => 'Seni & Pameran']) }}">Seni &amp; Pameran</a></li>
                        <li><a href="{{ route('events.index', ['kategori' => 'Olahraga & Hiburan']) }}">Olahraga &amp; Hiburan</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Pembayaran &amp; Keamanan</h6>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-white text-dark px-2 py-1">QRIS</span>
                        <span class="badge bg-white text-dark px-2 py-1">BCA</span>
                        <span class="badge bg-white text-dark px-2 py-1">Mandiri</span>
                        <span class="badge bg-white text-dark px-2 py-1">BNI</span>
                        <span class="badge bg-white text-dark px-2 py-1">Virtual Account</span>
                    </div>
                    <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.1);">
                        <div class="small fw-semibold text-white mb-1"><i class="bi bi-shield-check text-primary me-1"></i>Transaksi Terverifikasi</div>
                        <div class="small opacity-75" style="font-size: 0.78rem;">E-tiket dan QR Code langsung aktif setelah pembayaran dikonfirmasi.</div>
                    </div>
                </div>
            </div>

            <div class="border-top border-secondary mt-4 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
                <span>&copy; 2026 EventKuy Indonesia. All rights reserved.</span>
                <div class="d-flex gap-3">
                    <a href="{{ route('pages.terms') }}">Syarat &amp; Ketentuan</a>
                    <a href="{{ route('pages.privacy') }}">Kebijakan Privasi</a>
                    <a href="{{ route('pages.help') }}">Pusat Bantuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
