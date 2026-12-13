@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Admin</h3>
        <p class="text-muted mb-0">Ringkasan aktivitas platform, grafik pendapatan, dan moderasi EventKuy.</p>
    </div>

    @if ($pendingOrganizersCount > 0)
        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
            <div>
                <i class="bi bi-person-exclamation me-2"></i>
                Ada <strong>{{ $pendingOrganizersCount }}</strong> pengguna yang mengajukan diri menjadi <strong>Organizer</strong> dan menunggu persetujuan Anda.
            </div>
            <a href="{{ route('admin.users') }}" class="btn btn-sm btn-dark">Tinjau Pengajuan</a>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Pengguna</p>
                        <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                    </div>
                    <div class="bg-primary-subtle text-primary rounded-3 p-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Event</p>
                        <h3 class="fw-bold mb-0">{{ $totalEvents }}</h3>
                    </div>
                    <div class="bg-success-subtle text-success rounded-3 p-3">
                        <i class="bi bi-calendar-event fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Transaksi Berhasil</p>
                        <h3 class="fw-bold mb-0">{{ $totalTransactions }}</h3>
                    </div>
                    <div class="bg-warning-subtle text-warning rounded-3 p-3">
                        <i class="bi bi-receipt fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Pendapatan</p>
                        <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                    </div>
                    <div class="bg-info-subtle text-info rounded-3 p-3">
                        <i class="bi bi-cash-stack fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK KURVA & RINGKASAN --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold">Kurva Pendapatan &amp; Tiket Terjual per Event</h5>
                </div>
                <div class="card-body" style="height: 320px;">
                    <canvas id="adminRevenueCurve"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold">Komposisi Pengguna</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="height: 320px;">
                    <canvas id="adminRoleChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Event Menunggu Moderasi</h5>
                    <a href="{{ route('admin.moderation') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Event</th>
                                <th>Organizer</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendingEvents as $ev)
                                <tr>
                                    <td class="fw-semibold">{{ $ev->judul }}</td>
                                    <td>{{ $ev->organizer->name }}</td>
                                    <td>{{ $ev->tanggal_event->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Tidak ada event menunggu moderasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Transaksi Terbaru</h5>
                    <a href="{{ route('admin.transactions') }}" class="btn btn-sm btn-outline-primary">Pantau Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order No.</th>
                                <th>Event</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="fw-semibold">{{ $order->order_number }}</td>
                                    <td>{{ $order->event->judul }}</td>
                                    <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $order->status_pembayaran === 'Sudah Bayar' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $order->status_pembayaran }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('adminRevenueCurve'), {
        type: 'line',
        data: {
            labels: @json($chartEventLabels),
            datasets: [
                {
                    label: 'Pendapatan (Rp)',
                    data: @json($chartEventRevenue),
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.15)',
                    fill: true,
                    tension: 0.35,
                    yAxisID: 'y'
                },
                {
                    label: 'Tiket Terjual',
                    data: @json($chartEventTickets),
                    borderColor: '#e82868',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: false,
                    tension: 0.35,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',
                    title: { display: true, text: 'Pendapatan (Rp)' }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    title: { display: true, text: 'Tiket Terjual' }
                }
            }
        }
    });

    new Chart(document.getElementById('adminRoleChart'), {
        type: 'doughnut',
        data: {
            labels: ['Customer', 'Organizer', 'Admin'],
            datasets: [{
                data: @json($roleCounts),
                backgroundColor: ['#e82868', '#162238', '#f59e0b']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endpush
