@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="fw-bold mb-0">Tambah Pengguna</h2>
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
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama Pengguna</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Nama Pengguna" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <label for="no_hp" class="form-label fw-semibold">No. HP</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 8 karakter" required>
            </div>
            <div class="mb-4">
                <label for="role_pengguna" class="form-label fw-semibold">Role</label>
                <select class="form-select" id="role_pengguna" name="role_pengguna" required>
                    <option value="Customer" {{ old('role_pengguna') === 'Customer' ? 'selected' : '' }}>Customer</option>
                    <option value="Organizer" {{ old('role_pengguna') === 'Organizer' ? 'selected' : '' }}>Organizer</option>
                    <option value="Admin" {{ old('role_pengguna') === 'Admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan Pengguna</button>
        </form>
    </div>
</div>
@endsection
