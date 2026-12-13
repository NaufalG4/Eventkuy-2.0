@extends('layouts.organizer')

@section('title', 'Daftar Peserta')
@section('page_title', 'Daftar Peserta per Event')

@section('content')
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Daftar Peserta per Event</h2>
        <p class="text-muted mb-0">Filter acara, cari nama/kode tiket peserta, atau export daftar absensi ke CSV.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <form action="{{ route('organizer.participants') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control" style="width: 220px;" placeholder="Cari nama, email, kode tiket...">
            <select name="event_id" class="form-select" style="width: 210px;" onchange="this.form.submit()">
                <option value="">Semua Event</option>
                @foreach ($allEvents as $ev)
                    <option value="{{ $ev->id }}" {{ (string) ($eventId ?? '') === (string) $ev->id ? 'selected' : '' }}>
                        {{ $ev->judul }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if (! empty($search) || ! empty($eventId))
                <a href="{{ route('organizer.participants') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('organizer.participants.export', array_filter(['event_id' => $eventId ?? null, 'q' => $search ?? null])) }}"
           class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
        </a>
    </div>
</div>

<div class="accordion" id="participantsAccordion">
    @forelse ($events as $index => $event)
        @php
            $totalPesertaEvent = $event->orders->sum('quantity');
            $totalTransaksiEvent = $event->orders->count();
        @endphp
        <div class="accordion-item mb-3 border rounded shadow-sm overflow-hidden">
            <h2 class="accordion-header" id="heading-{{ $event->id }}">
                <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }} bg-white" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapse-{{ $event->id }}"
                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse-{{ $event->id }}">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center w-100 me-3 gap-2">
                        <div>
                            <span class="fw-bold">{{ $event->judul }}</span>
                            <small class="text-muted d-block">{{ $event->tanggal_event->format('d M Y') }} &bull; {{ $event->venue }}</small>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-primary fs-6">{{ number_format($totalPesertaEvent, 0, ',', '.') }} Tiket</span>
                            <span class="badge bg-light text-dark border">{{ $totalTransaksiEvent }} Transaksi</span>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapse-{{ $event->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                 aria-labelledby="heading-{{ $event->id }}" data-bs-parent="#participantsAccordion">
                <div class="accordion-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Peserta</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Kode Tiket</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($event->orders as $order)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $order->nama_pemesan }}</div>
                                            <small class="text-muted">{{ $order->email_pemesan }} &bull; {{ $order->no_hp_pemesan }}</small>
                                        </td>
                                        <td>{{ $order->category->nama_kategori }}</td>
                                        <td>{{ $order->quantity }}</td>
                                        <td>
                                            @foreach ($order->tickets as $ticket)
                                                @php
                                                    $tBadge = match($ticket->status_tiket) {
                                                        'Aktif' => 'bg-primary',
                                                        'Sudah Digunakan' => 'bg-success',
                                                        default => 'bg-secondary',
                                                    };
                                                @endphp
                                                <span class="badge {{ $tBadge }}">
                                                    {{ $ticket->kode_tiket }}
                                                </span>
                                            @endforeach
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada transaksi peserta yang sesuai untuk event ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Belum ada event yang dibuat.</div>
    @endforelse
</div>
@endsection
