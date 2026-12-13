@extends('layouts.customer')

@section('title', 'Data Pemesan - EventKuy')

@section('content')
<div class="container my-4 my-lg-5">
    <div class="ek-stepper">
        <span class="ek-step active"><i class="bi bi-1-circle-fill"></i> Data Pemesan</span>
        <i class="bi bi-chevron-right text-muted"></i>
        <span class="ek-step"><i class="bi bi-2-circle"></i> Pembayaran</span>
        <i class="bi bi-chevron-right text-muted"></i>
        <span class="ek-step"><i class="bi bi-3-circle"></i> E-Tiket Terbit</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="ek-card">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 fw-bold">Detail Pemesan</h4>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        <i class="bi bi-person-check me-1"></i>Terisi otomatis dari Profil
                    </span>
                </div>
                <div class="p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php
                        $user = auth()->user();
                        $defaultNama = old('nama_pemesan', $user->name ?? $lastOrder->nama_pemesan ?? '');
                        $defaultEmail = old('email_pemesan', $user->email ?? $lastOrder->email_pemesan ?? '');
                        $defaultHp = old('no_hp_pemesan', $user->no_hp ?? $lastOrder->no_hp_pemesan ?? '');
                        $defaultIdentitas = old('nomor_identitas', $user->nomor_identitas ?? $lastOrder->nomor_identitas ?? '');
                        $defaultTglLahir = old('tanggal_lahir', optional($user->tanggal_lahir)->format('Y-m-d') ?? optional($lastOrder?->tanggal_lahir)->format('Y-m-d') ?? '');
                        $defaultGender = old('jenis_kelamin', $user->jenis_kelamin ?? $lastOrder->jenis_kelamin ?? '');
                        $defaultMetode = old('metode_pembayaran', $lastOrder->metode_pembayaran ?? 'Transfer Bank');
                        $subtotal = $category->harga * $quantity;
                    @endphp

                    <form action="{{ route('customer.checkout.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="ticket_category_id" value="{{ $category->id }}">
                        <input type="hidden" name="quantity" value="{{ $quantity }}">

                        <div class="mb-3">
                            <label for="nama_pemesan" class="form-label fw-semibold small">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan"
                                   value="{{ $defaultNama }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email_pemesan" class="form-label fw-semibold small">Email (untuk E-Tiket)</label>
                                <input type="email" class="form-control" id="email_pemesan" name="email_pemesan"
                                       value="{{ $defaultEmail }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="no_hp_pemesan" class="form-label fw-semibold small">No. Handphone</label>
                                <input type="text" class="form-control" id="no_hp_pemesan" name="no_hp_pemesan"
                                       value="{{ $defaultHp }}" placeholder="08xxxxxxxxxx" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nomor_identitas" class="form-label fw-semibold small">Nomor Identitas (KTP/SIM/Kartu Pelajar)</label>
                            <input type="text" class="form-control" id="nomor_identitas" name="nomor_identitas"
                                   value="{{ $defaultIdentitas }}" placeholder="Masukkan nomor identitas" required>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="tanggal_lahir" class="form-label fw-semibold small">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ $defaultTglLahir }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small d-block">Jenis Kelamin</label>
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki-laki" value="laki-laki" {{ $defaultGender === 'laki-laki' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="laki-laki">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="perempuan" {{ $defaultGender === 'perempuan' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </div>
                        </div>

                        {{-- KODE PROMO --}}
                        <div class="mb-4 p-3 rounded-3 border bg-light">
                            <label for="kode_promo" class="form-label fw-semibold small mb-2">
                                <i class="bi bi-ticket-detailed text-primary me-1"></i>Punya Kode Promo? (Opsional)
                            </label>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control text-uppercase" id="kode_promo" name="kode_promo"
                                       value="{{ old('kode_promo') }}" placeholder="Contoh: EVENTKUY20">
                                <button class="btn btn-outline-primary fw-semibold" type="button" id="applyPromoBtn">Terapkan</button>
                            </div>
                            @if (isset($activePromos) && $activePromos->isNotEmpty())
                                <div class="d-flex flex-wrap gap-1 align-items-center small">
                                    <span class="text-muted me-1">Promo tersedia (1x per akun):</span>
                                    @foreach ($activePromos as $p)
                                        <button type="button" class="badge bg-white text-primary border promo-chip" data-code="{{ $p->kode }}" style="cursor:pointer;">
                                            {{ $p->kode }} ({{ $p->tipe_diskon === 'persen' ? $p->nilai_diskon . '%' : 'Rp ' . number_format($p->nilai_diskon, 0, ',', '.') }})
                                        </button>
                                    @endforeach
                                </div>
                            @else
                                <div class="small text-muted">Setiap kode promo berlaku 1x per akun. Tidak ada promo baru yang tersedia untuk akun ini saat ini.</div>
                            @endif
                            <div id="promoFeedback" class="small mt-2 d-none"></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small d-block mb-2">Pilih Metode Pembayaran</label>
                            <div class="row g-2">
                                @php
                                    $methods = [
                                        ['val' => 'Transfer Bank', 'id' => 'pay_bank', 'icon' => 'bi-bank', 'desc' => 'BCA / Mandiri / BNI'],
                                        ['val' => 'QRIS', 'id' => 'pay_qris', 'icon' => 'bi-qr-code-scan', 'desc' => 'Semua E-Wallet & Mobile Bank'],
                                        ['val' => 'Virtual Account', 'id' => 'pay_va', 'icon' => 'bi-credit-card-2-front', 'desc' => 'Verifikasi otomatis'],
                                    ];
                                @endphp
                                @foreach ($methods as $m)
                                    <div class="col-md-4">
                                        <input type="radio" class="btn-check" name="metode_pembayaran" id="{{ $m['id'] }}" value="{{ $m['val'] }}"
                                               {{ $defaultMetode === $m['val'] ? 'checked' : '' }} required>
                                        <label class="ek-pay-card" for="{{ $m['id'] }}">
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <i class="bi {{ $m['icon'] }} text-primary fs-5"></i>
                                                <strong class="small">{{ $m['val'] }}</strong>
                                            </div>
                                            <small class="text-muted d-block" style="font-size: 0.74rem;">{{ $m['desc'] }}</small>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="btn btn-ek-primary w-100 py-2">Lanjutkan ke Pembayaran</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="ek-card sticky-top" style="top: 5.5rem;">
                <img src="{{ $event->banner_url }}" class="w-100" style="height: 200px; object-fit: cover;" alt="{{ $event->judul }}">
                <div class="p-4">
                    <span class="badge bg-primary-subtle text-primary mb-2">{{ $event->kategori_event }}</span>
                    <h5 class="fw-bold mb-1">{{ $event->judul }}</h5>
                    <p class="text-muted small mb-3"><i class="bi bi-calendar-event me-1"></i>{{ $event->tanggal_event->format('d M Y') }} &bull; {{ $event->venue }}</p>
                    <hr>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Kategori Tiket</span>
                        <strong>{{ $category->nama_kategori }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Harga Satuan</span>
                        <span>Rp {{ number_format($category->harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Jumlah</span>
                        <span>{{ $quantity }} tiket</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small d-none text-success" id="discountRow">
                        <span>Diskon Promo</span>
                        <strong id="discountAmount">- Rp 0</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="ek-price fs-4" id="finalTotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const subtotal = {{ $subtotal }};
    const promoInput = document.getElementById('kode_promo');
    const promoFeedback = document.getElementById('promoFeedback');
    const discountRow = document.getElementById('discountRow');
    const discountAmount = document.getElementById('discountAmount');
    const finalTotal = document.getElementById('finalTotal');

    async function validatePromo() {
        const code = (promoInput.value || '').trim();
        if (!code) {
            promoFeedback.className = 'small mt-2 d-none';
            discountRow.classList.add('d-none');
            finalTotal.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            return;
        }
        const url = `{{ route('customer.promo.check') }}?kode=${encodeURIComponent(code)}&subtotal=${subtotal}`;
        const res = await fetch(url);
        const data = await res.json();

        promoFeedback.classList.remove('d-none');
        if (data.valid) {
            promoInput.value = data.kode;
            promoFeedback.className = 'small mt-2 text-success fw-semibold';
            promoFeedback.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>${data.message}`;
            discountRow.classList.remove('d-none');
            discountAmount.textContent = '- Rp ' + data.diskon.toLocaleString('id-ID');
            finalTotal.textContent = 'Rp ' + data.total.toLocaleString('id-ID');
        } else {
            promoFeedback.className = 'small mt-2 text-danger';
            promoFeedback.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>${data.message}`;
            discountRow.classList.add('d-none');
            finalTotal.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        }
    }

    document.getElementById('applyPromoBtn')?.addEventListener('click', validatePromo);
    document.querySelectorAll('.promo-chip').forEach(btn => {
        btn.addEventListener('click', () => {
            promoInput.value = btn.dataset.code;
            validatePromo();
        });
    });
</script>
@endpush
