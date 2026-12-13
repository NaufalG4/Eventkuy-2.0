@extends('layouts.organizer')

@section('title', 'Dashboard Organizer')
@section('page_title', 'Dashboard Organizer')

@section('content')
<div class="container-fluid px-2 px-lg-4">
    <div class="mb-4">
        <h2 class="fw-bold">Selamat datang, {{ auth()->user()->name }}</h2>
        <p class="text-muted mb-0">Ringkasan event, grafik penjualan tiket, dan pendapatan Anda.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Event</p>
                    <h3 class="fw-bold mb-0">{{ $totalEvents }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Tiket Terjual</p>
                    <h3 class="fw-bold mb-0">{{ number_format($totalTiket, 0, ',', '.') }} <small class="text-muted fs-6">/ {{ number_format($totalKuota, 0, ',', '.') }}</small></h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pendapatan</p>
                    <h3 class="fw-bold text-success mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK RINGKASAN PENJUALAN --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold">Grafik Penjualan Tiket &amp; Pendapatan per Event</h5>
                </div>
                <div class="card-body" style="height: 320px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold">Rasio Kuota Tiket</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="height: 320px;">
                    <canvas id="quotaChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('organizer.events.create') }}" class="card text-decoration-none text-dark shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <i class="bi bi-plus-circle fs-2 text-primary mb-2 d-block"></i>
                    <h5 class="card-title mb-0">Tambah Event</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('organizer.tickets.validate') }}" class="card text-decoration-none text-dark shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <i class="bi bi-qr-code-scan fs-2 text-success mb-2 d-block"></i>
                    <h5 class="card-title mb-0">Validasi Tiket</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('organizer.participants') }}" class="card text-decoration-none text-dark shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <i class="bi bi-people fs-2 text-info mb-2 d-block"></i>
                    <h5 class="card-title mb-0">Peserta per Event</h5>
                </div>
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Ringkasan Event &amp; Total Peserta</h5>
            <a href="{{ route('organizer.events') }}" class="btn btn-sm btn-outline-primary">Kelola Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul Event</th>
                        <th>Tanggal</th>
                        <th>Venue</th>
                        <th>Total Peserta</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events->take(5) as $event)
                        <tr>
                            <td class="fw-semibold">{{ $event->judul }}</td>
                            <td>{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td>{{ $event->venue }}</td>
                            <td><span class="badge bg-primary">{{ number_format($event->categories->sum('terjual'), 0, ',', '.') }} Peserta</span></td>
                            <td>
                                <span class="badge {{ $event->status_event === 'Disetujui' ? 'bg-success' : ($event->status_event === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ $event->status_event }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada event.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const labels = @json($chartLabels);
    const tiketData = @json($chartTiketTerjual);
    const pendapatanData = @json($chartPendapatan);

    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Tiket Terjual',
                    data: tiketData,
                    backgroundColor: 'rgba(13, 110, 253, 0.75)',
                    borderRadius: 6,
                    yAxisID: 'y'
                },
                {
                    label: 'Pendapatan (Rp)',
                    data: pendapatanData,
                    type: 'line',
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.15)',
                    tension: 0.3,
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
                    title: { display: true, text: 'Jumlah Tiket' }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    title: { display: true, text: 'Pendapatan (Rp)' }
                }
            }
        }
    });

    new Chart(document.getElementById('quotaChart'), {
        type: 'doughnut',
        data: {
            labels: ['Terjual', 'Sisa Kuota'],
            datasets: [{
                data: [{{ $totalTiket }}, {{ $sisaKuota }}],
                backgroundColor: ['#e82868', '#e9ecef']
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
