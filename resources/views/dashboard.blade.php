@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- HEADER -->
<div class="mb-4 animate delay-1">
    <h4 class="fw-bold">Dashboard</h4>
    <p class="text-muted">Ringkasan aktivitas perpustakaan</p>
</div>

<div class="row">

    <!-- TOTAL BUKU -->
    <div class="col-6 col-md-6 col-lg-3 mb-3 animate delay-1">
        <div class="card text-center p-3 h-100"
             onclick="window.location='/buku'">
            <i class="bi bi-book display-6 mb-2" style="color:#ffb7a5;"></i>
            <h5 class="counter" data-target="{{ $books }}">0</h5>
            <small class="text-muted">Total Buku</small>
        </div>
    </div>

    <!-- DIPINJAM -->
   <div class="col-6 col-md-6 col-lg-3 mb-3 animate delay-2">
    <div class="card text-center p-3 h-100"
         onclick="window.location='/loans'">
        <i class="bi bi-arrow-repeat display-6 mb-2" style="color:#a8d8ff;"></i>
        <h5>{{ $activeLoans }}</h5>
        <small class="text-muted">Sedang Dipinjam</small>
    </div>
</div>

<!-- MENUNGGU -->
<div class="col-6 col-md-6 col-lg-3 mb-3 animate delay-3">
    <div class="card text-center p-3 h-100"
         onclick="window.location='/admin/approvals'">
        <i class="bi bi-hourglass-split display-6 mb-2" style="color:#b8f2e6;"></i>
        <h5>{{ $pendingLoans }}</h5>
        <small class="text-muted">Menunggu</small>
    </div>
</div>

    <!-- SISA -->
    <div class="col-6 col-md-6 col-lg-3 mb-3 animate delay-4">
        <div class="card text-center p-3 h-100"
             onclick="window.location='/buku'">
            <i class="bi bi-check-circle display-6 mb-2" style="color:#ffd6d6;"></i>
            <h5>{{ $books - $activeLoans }}</h5>
            <small class="text-muted">Sisa Buku</small>
        </div>
    </div>

</div>

<!-- QUICK ACTION -->
<div class="row mt-3">

    <div class="col-6 col-md-3 mb-2 animate delay-1">
        <a href="/buku" class="btn btn-custom w-100">📚 Buku</a>
    </div>

    <div class="col-6 col-md-3 mb-2 animate delay-2">
        <a href="{{ route('peminjaman') }}" class="btn btn-custom w-100">➕ Pinjam</a>
    </div>

    <div class="col-6 col-md-3 mb-2 animate delay-3">
        <a href="/pengembalian" class="btn btn-custom w-100">↩ Kembali</a>
    </div>

    <div class="col-6 col-md-3 mb-2 animate delay-4">
        <a href="/dashboard" class="btn btn-custom w-100">📊 Refresh</a>
    </div>

</div>

<!-- INFO -->
<div class="row mt-4">

    <div class="col-lg-6 mb-3 animate delay-2">
        <div class="card p-4">
            <h6 class="mb-3">📊 Ringkasan</h6>

            <ul class="list-unstyled mb-0">
                <li class="mb-2">📚 Total Buku: {{ $books }}</li>
                <li class="mb-2">🔄 Sedang Dipinjam: {{ $activeLoans }}</li>
                <li class="mb-2">⏳ Menunggu: {{ $pendingLoans }}</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-6 mb-3 animate delay-3">
        <div class="card p-4">
            <h6 class="mb-3">👋 Informasi</h6>

            <p class="text-muted mb-0">
                Selamat datang di sistem perpustakaan.  
                Gunakan menu di samping untuk mengelola buku, peminjaman, dan pengembalian.
            </p>
        </div>
    </div>

</div>

@endsection