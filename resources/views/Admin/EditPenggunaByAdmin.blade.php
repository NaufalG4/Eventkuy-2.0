@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="fw-bold mb-0">Edit Pengguna</h2>
    <a href="{{ route('admin.users') }}" class="btn btn-secondary">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama Pengguna</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="mb-3">
                <label for="no_hp" class="form-label fw-semibold">No. HP</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="role_pengguna" class="form-label fw-semibold">Role</label>
                    <select class="form-select" id="role_pengguna" name="role_pengguna" required>
                        <option value="Customer" {{ old('role_pengguna', $user->role_pengguna) === 'Customer' ? 'selected' : '' }}>Customer</option>
                        <option value="Organizer" {{ old('role_pengguna', $user->role_pengguna) === 'Organizer' ? 'selected' : '' }}>Organizer</option>
                        <option value="Admin" {{ old('role_pengguna', $user->role_pengguna) === 'Admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label for="status_akun" class="form-label fw-semibold">Status Akun</label>
                    <select class="form-select" id="status_akun" name="status_akun" required>
                        <option value="Aktif" {{ old('status_akun', $user->status_akun) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ old('status_akun', $user->status_akun) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
