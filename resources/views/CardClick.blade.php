@extends('layouts.customer')

@section('title', $event->judul . ' - EventKuy')

@section('content')
<div class="container my-4 my-lg-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('events.index') }}" class="text-decoration-none">Eksplor Event</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $event->judul }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="ek-card mb-4">
                <img src="{{ $event->banner_url }}" class="w-100" style="max-height: 420px; object-fit: cover;" alt="{{ $event->judul }}">
                <div class="p-4">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">
                            <i class="bi bi-patch-check-fill me-1"></i>Event Terverifikasi
                        </span>
                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-semibold">
                            <i class="bi bi-tag me-1 text-primary"></i>{{ $event->kategori_event }}
                        </span>
                    </div>
                    <h1 class="fw-bolder h2 mb-3">{{ $event->judul }}</h1>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Tanggal</small>
                                <strong class="small"><i class="bi bi-calendar-event text-primary me-1"></i>{{ $event->tanggal_event->format('d F Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Waktu</small>
                                <strong class="small"><i class="bi bi-clock text-primary me-1"></i>{{ $event->waktu_mulai ?: 'Sesuai Jadwal' }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Lokasi</small>
                                <strong class="small"><i class="bi bi-geo-alt text-primary me-1"></i>{{ $event->venue }}</strong>
                            </div>
                        </div>
                    </div>

                    @if ($event->organizer)
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 border bg-light mb-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                <i class="bi bi-building"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Diselenggarakan oleh</small>
                                <strong class="small">{{ $event->organizer->name }}</strong>
                            </div>
                        </div>
                    @endif

                    <h5 class="fw-bold mb-2">Tentang Event Ini</h5>
                    <p class="text-muted mb-4" style="white-space: pre-line;">{{ $event->deskripsi }}</p>

                    <div class="border-top pt-3">
                        <h6 class="fw-bold mb-2">Informasi Penting &amp; Ketentuan</h6>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>E-tiket dan QR Code langsung aktif setelah pembayaran dikonfirmasi.</li>
                            <li>Siapkan kartu identitas (KTP/SIM/Kartu Pelajar) yang sesuai saat penukaran atau masuk venue.</li>
                            <li>Setiap kode tiket hanya berlaku untuk satu kali pemindaian di pintu masuk.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ek-card sticky-top" style="top: 5.5rem;">
                <div class="p-3 text-white" style="background: linear-gradient(135deg, #162238, #e82868);">
                    <h5 class="fw-bold mb-0"><i class="bi bi-ticket-perforated me-2"></i>Pilih Tiket</h5>
                </div>
                <div class="p-4">
                    @if ($event->categories->isEmpty())
                        <p class="text-muted mb-0">Belum ada kategori tiket tersedia.</p>
                    @else
                        <form action="{{ route('customer.checkout') }}" method="GET" id="ticketSelectForm">
                            <div class="d-flex flex-column gap-2 mb-3">
                                @foreach ($event->categories as $idx => $category)
                                    @php
                                        $sisa = $category->sisaKuota();
                                        $available = $sisa > 0 && $category->status_kategori === 'Tersedia';
                                    @endphp
                                    <label class="border rounded-3 p-3 d-block {{ $available ? '' : 'opacity-50 bg-light' }}" style="cursor: {{ $available ? 'pointer' : 'not-allowed' }};">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="form-check">
                                                <input class="form-check-input category-radio" type="radio"
                                                       name="category_id" value="{{ $category->id }}"
                                                       data-price="{{ $category->harga }}"
                                                       {{ $idx === 0 && $available ? 'checked' : '' }}
                                                       {{ $available ? '' : 'disabled' }} required>
                                                <span class="fw-bold">{{ $category->nama_kategori }}</span>
                                            </div>
                                            <span class="ek-price">Rp {{ number_format($category->harga, 0, ',', '.') }}</span>
                                        </div>
                                        <small class="text-muted d-block mt-1">{{ $category->deskripsi_benefit ?: 'Akses sesuai kategori' }}</small>
                                        <small class="badge {{ $available ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} mt-2">
                                            {{ $available ? "Sisa {$sisa} tiket" : 'Habis / Ditutup' }}
                                        </small>
                                    </label>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label for="quantity" class="fw-semibold mb-0">Jumlah Tiket</label>
                                <div class="input-group" style="width: 130px;">
                                    <button class="btn btn-outline-secondary" type="button" id="qtyMinus">-</button>
                                    <input type="number" name="quantity" id="quantity" class="form-control text-center fw-bold" value="1" min="1" max="10" readonly>
                                    <button class="btn btn-outline-secondary" type="button" id="qtyPlus">+</button>
                                </div>
                            </div>

                            <div class="bg-light rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                                <span class="text-muted small fw-semibold">Total Estimasi</span>
                                <span class="ek-price fs-5" id="liveTotal">Rp 0</span>
                            </div>

                            @auth
                                @if (auth()->user()->role_pengguna === 'Customer')
                                    <button type="submit" class="btn btn-ek-primary w-100 py-2">Pesan Tiket Sekarang</button>
                                @else
                                    <div class="alert alert-warning small mb-0">Masuk sebagai Customer untuk memesan tiket.</div>
                                @endif
                            @else
                                <a href="{{ route('signin') }}" class="btn btn-ek-primary w-100 py-2">Masuk untuk Memesan Tiket</a>
                            @endauth
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const qtyInput = document.getElementById('quantity');
    const liveTotalEl = document.getElementById('liveTotal');

    function updateLiveTotal() {
        const checked = document.querySelector('.category-radio:checked');
        if (!checked || !qtyInput || !liveTotalEl) return;
        const price = parseInt(checked.dataset.price || '0', 10);
        const qty = parseInt(qtyInput.value || '1', 10);
        liveTotalEl.textContent = 'Rp ' + (price * qty).toLocaleString('id-ID');
    }

    document.querySelectorAll('.category-radio').forEach(r => r.addEventListener('change', updateLiveTotal));
    document.getElementById('qtyMinus')?.addEventListener('click', () => {
        if (parseInt(qtyInput.value, 10) > 1) {
            qtyInput.value = parseInt(qtyInput.value, 10) - 1;
            updateLiveTotal();
        }
    });
    document.getElementById('qtyPlus')?.addEventListener('click', () => {
        if (parseInt(qtyInput.value, 10) < 10) {
            qtyInput.value = parseInt(qtyInput.value, 10) + 1;
            updateLiveTotal();
        }
    });
    updateLiveTotal();
</script>
@endpush
