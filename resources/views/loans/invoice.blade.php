@extends('layouts.app')

@section('title', 'Invoice Peminjaman - ' . $loan->id)

@section('content')
<style>
@media print {
    @page { margin: 1cm; }
    body * { visibility: hidden; }
    .invoice-container, .invoice-container * { visibility: visible; }
    .invoice-container { position: absolute; left: 0; top: 0; width: 100%; }
    .no-print { display: none !important; }
    button, a.btn { display: none !important; }
}
.invoice-header { border-bottom: 3px solid #007bff; padding-bottom: 20px; margin-bottom: 30px; }
</style>

<div class="container-fluid invoice-container">
    <div class="row">
        <div class="col-12">
            <div class="text-center invoice-header">
                <h2 class="mb-1 fw-bold text-primary">
                    <i class="bi bi-book-half me-2"></i>PERPUSTAKAAN WAWA
                </h2>
                <p class="mb-2">Invoice Peminjaman Buku</p>
                <h5 class="fw-bold text-secondary mb-0">No: #{{ $loan->id }}</h5>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold text-dark mb-2">Data Anggota:</h6>
                    <table class="table table-borderless">
                        <tr><td class="fw-semibold">Nama:</td><td>{{ $loan->member_name }}</td></tr>
                        <tr><td class="fw-semibold">Petugas:</td><td>{{ session('user.name') ?? 'Admin' }}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-dark mb-2">Data Transaksi:</h6>
                    <table class="table table-borderless">
                        <tr><td class="fw-semibold">Tgl Pinjam:</td><td>{{ $loan->loan_date->format('d M Y') }}</td></tr>
                        <tr><td class="fw-semibold">Batas Kembali:</td><td>{{ $loan->due_date->format('d M Y') }}</td></tr>
                        @if($loan->return_date)
                        <tr><td class="fw-semibold">Tgl Kembali:</td><td>{{ $loan->return_date->format('d M Y') }}</td></tr>
                        @endif
                        <tr><td class="fw-semibold">Status:</td><td>
                            @if($loan->status == 'returned')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($loan->status == 'approved')
                                <span class="badge bg-warning">Aktif</span>
                            @elseif($loan->status == 'pending')
                                <span class="badge bg-info">Menunggu</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                            @endif
                        </td></tr>
                    </table>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-book me-2"></i>Detail Buku</h6>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <td class="fw-semibold">Judul:</td>
                            <td>{{ $loan->book->title }}</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Pengarang:</td>
                            <td>{{ $loan->book->author }}</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Penerbit:</td>
                            <td>{{ $loan->book->publisher }} ({{ $loan->book->year }})</td>
                        </tr>
                        @if($loan->fine > 0)
                        <tr>
                            <td class="fw-semibold text-danger">Denda:</td>
                            <td><strong class="text-danger">Rp {{ number_format($loan->fine) }}</strong></td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            <div class="text-center mt-4 no-print">
                <button onclick="window.print()" class="btn btn-primary btn-lg">
                    <i class="bi bi-printer me-2"></i>Cetak Invoice
                </button>
                <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary btn-lg ms-2">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection

