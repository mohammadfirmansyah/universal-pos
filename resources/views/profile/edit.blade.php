@extends('layouts.app')

@section('title', 'Profil - UniversalPOS')
@section('page-title')
    <i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya
@endsection
@section('page-subtitle', 'Kelola informasi akun Anda')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-pencil-square me-2"></i>Edit Profil</div>
                <div class="card-body p-4">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium">Nama Lengkap</label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', auth()->user()->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="username" class="form-label fw-medium">Username</label>
                                <input type="text" name="username" id="username"
                                       class="form-control @error('username') is-invalid @enderror"
                                       value="{{ old('username', auth()->user()->username) }}" required>
                                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted">Role</label>
                            <input type="text" class="form-control" value="{{ ucfirst(auth()->user()->role) }}" disabled>
                        </div>

                        <hr class="my-4">

                        <h6 class="text-muted text-uppercase small fw-bold mb-3">
                            <i class="bi bi-shield-lock me-1"></i>Ubah Password <span class="fw-normal text-muted">(opsional)</span>
                        </h6>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="new_password" class="form-label fw-medium">Password Baru</label>
                                <input type="password" name="new_password" id="new_password"
                                       class="form-control @error('new_password') is-invalid @enderror"
                                       placeholder="Minimal 6 karakter">
                                @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="new_password_confirmation" class="form-label fw-medium">Konfirmasi Password</label>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                       class="form-control" placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i> Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
