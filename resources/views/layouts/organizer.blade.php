<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EventKuy Partner')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/eventkuy.css" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="d-lg-flex overflow-x-hidden">
        <aside class="ek-portal-sidebar offcanvas-lg offcanvas-start flex-shrink-0"
               tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
            <div class="offcanvas-header border-bottom border-secondary">
                <h5 class="offcanvas-title fw-bold" id="sidebarLabel">EventKuy Partner</h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3">
                <div class="px-2 py-3 mb-2 border-bottom border-secondary d-none d-lg-block">
                    <div class="fw-bold fs-5 text-white">EventKuy <span class="badge bg-primary fs-6">Partner</span></div>
                    <small class="text-secondary">{{ auth()->user()->name }}</small>
                </div>

                <ul class="nav nav-pills flex-column gap-1 mb-auto mt-2">
                    <li class="nav-item">
                        <a href="{{ route('organizer.dashboard') }}" class="nav-link {{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('organizer.events') }}" class="nav-link {{ request()->routeIs('organizer.events*') ? 'active' : '' }}">
                            <i class="bi bi-calendar-event"></i> Kelola Event
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('organizer.categories') }}" class="nav-link {{ request()->routeIs('organizer.categories*', 'organizer.quotas') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i> Kelola Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('organizer.moderation') }}" class="nav-link {{ request()->routeIs('organizer.moderation') ? 'active' : '' }}">
                            <i class="bi bi-shield-check"></i> Moderasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('organizer.participants') }}" class="nav-link {{ request()->routeIs('organizer.participants') ? 'active' : '' }}">
                            <i class="bi bi-people"></i> Daftar Peserta
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('organizer.sales') }}" class="nav-link {{ request()->routeIs('organizer.sales*') ? 'active' : '' }}">
                            <i class="bi bi-graph-up-arrow"></i> Penjualan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('organizer.tickets.validate') }}" class="nav-link {{ request()->routeIs('organizer.tickets*') ? 'active' : '' }}">
                            <i class="bi bi-qr-code-scan"></i> Validasi Tiket
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('profile.show') }}" class="nav-link">
                            <i class="bi bi-person-gear"></i> Profil Saya
                        </a>
                    </li>
                </ul>

                <hr class="border-secondary">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3">
                        <i class="bi bi-box-arrow-left me-2"></i>Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-grow-1 min-vw-0">
            <nav class="navbar bg-white border-bottom px-3">
                <div class="container-fluid">
                    <button class="btn btn-light border" type="button"
                            id="sidebarToggle" aria-controls="sidebar" aria-label="Toggle menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <span class="navbar-brand mb-0 h5 fw-bold ms-3 me-auto">@yield('page_title', 'Dashboard Organizer')</span>
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                        <i class="bi bi-globe me-1"></i>Lihat Web
                    </a>
                </div>
            </nav>

            <main class="container-fluid p-3 p-lg-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            if (window.innerWidth >= 992) {
                document.documentElement.classList.toggle('sidebar-collapsed');
            } else {
                const sidebarEl = document.getElementById('sidebar');
                if (sidebarEl) bootstrap.Offcanvas.getOrCreateInstance(sidebarEl).toggle();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
