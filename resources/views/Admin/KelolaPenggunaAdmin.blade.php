@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Kelola Pengguna</h2>
        <p class="text-muted mb-0">Filter berdasarkan role, cari akun dengan cepat, atau tinjau pengajuan Organizer.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Tambah Pengguna
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($pendingOrganizers->isNotEmpty())
    <div class="card border-warning shadow-sm mb-4">
        <div class="card-header bg-warning-subtle">
            <h5 class="mb-0 fw-bold"><i class="bi bi-person-check me-2"></i>Pengajuan Menjadi Organizer ({{ $pendingOrganizers->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Alasan / Organisasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendingOrganizers as $applicant)
                        <tr>
                            <td class="fw-semibold">{{ $applicant->name }}</td>
                            <td>{{ $applicant->email }}</td>
                            <td>{{ $applicant->no_hp ?: '-' }}</td>
                            <td style="max-width: 320px;">{{ $applicant->organizer_reason ?: '-' }}</td>
                            <td class="d-flex gap-2">
                                <form action="{{ route('admin.users.approve-organizer', $applicant) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                </form>
                                <form action="{{ route('admin.users.reject-organizer', $applicant) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- Quick Role Tabs & Search Bar --}}
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users', array_filter(['q' => $search, 'status' => $status])) }}"
                   class="btn btn-sm {{ empty($role) ? 'btn-dark' : 'btn-outline-secondary' }}">
                    Semua <span class="badge bg-light text-dark ms-1">{{ $roleCounts['all'] }}</span>
                </a>
                <a href="{{ route('admin.users', array_filter(['role' => 'Customer', 'q' => $search, 'status' => $status])) }}"
                   class="btn btn-sm {{ $role === 'Customer' ? 'btn-info text-dark fw-semibold' : 'btn-outline-secondary' }}">
                    Customer <span class="badge bg-light text-dark ms-1">{{ $roleCounts['Customer'] }}</span>
                </a>
                <a href="{{ route('admin.users', array_filter(['role' => 'Organizer', 'q' => $search, 'status' => $status])) }}"
                   class="btn btn-sm {{ $role === 'Organizer' ? 'btn-primary fw-semibold' : 'btn-outline-secondary' }}">
                    Organizer <span class="badge bg-light text-dark ms-1">{{ $roleCounts['Organizer'] }}</span>
                </a>
                <a href="{{ route('admin.users', array_filter(['role' => 'Admin', 'q' => $search, 'status' => $status])) }}"
                   class="btn btn-sm {{ $role === 'Admin' ? 'btn-secondary fw-semibold' : 'btn-outline-secondary' }}">
                    Admin <span class="badge bg-light text-dark ms-1">{{ $roleCounts['Admin'] }}</span>
                </a>
            </div>

            <form action="{{ route('admin.users') }}" method="GET" class="d-flex flex-wrap gap-2">
                @if ($role)
                    <input type="hidden" name="role" value="{{ $role }}">
                @endif
                <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control form-control-sm" style="width: 210px;" placeholder="Cari nama, email, no. HP...">
                <select name="status" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ $status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ $status === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if (! empty($search) || ! empty($role) || ! empty($status))
                    <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    @php
                        $roleBadge = match ($user->role_pengguna) {
                            'Admin' => 'bg-dark text-white',
                            'Organizer' => 'bg-primary text-white',
                            default => 'bg-info text-dark',
                        };
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->no_hp ?: '-' }}</td>
                        <td><span class="badge {{ $roleBadge }}">{{ $user->role_pengguna }}</span></td>
                        <td>
                            <span class="badge {{ $user->status_akun === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $user->status_akun }}
                            </span>
                        </td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">Edit</a>
                            @if ($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada pengguna yang sesuai dengan pencarian/filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
            <small class="text-muted">
                Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
            </small>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
