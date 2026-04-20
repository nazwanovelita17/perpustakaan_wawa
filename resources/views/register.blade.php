@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="row justify-content-center min-vh-100 align-items-center py-5">
    <div class="col-md-4">
        <div class="card shadow-lg border-0">
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <i class="bi bi-person-plus display-1 text-success mb-3"></i>
                    <h2 class="mb-1">Daftar Akun</h2>
                    <p class="text-muted">Buat akun baru</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.process') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control form-control-lg @error('username') is-invalid @enderror" 
                               name="username" value="{{ old('username') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                               name="password" required min="4">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <input type="password" class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror" 
                               name="password_confirmation" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Daftar
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-decoration-none">
                        Sudah punya akun? <strong>Masuk</strong>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.min-vh-100 { min-height: 100vh; }
</style>
@endsection

