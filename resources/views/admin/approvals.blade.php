@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2 class="mb-0">
            <i class="bi bi-check-circle me-2 text-info"></i>
            Persetujuan Peminjaman
        </h2>
        <p class="text-muted">{{ $pendingLoans->count() }} menunggu persetujuan</p>
    </div>
</div>

@if($pendingLoans->isEmpty())
<div class="text-center py-5">
    <i class="bi bi-check-circle display-4 text-success mb-4"></i>
    <h4>Tidak ada peminjaman menunggu</h4>
    <a href="/dashboard" class="btn btn-primary">Kembali Dashboard</a>
</div>
@else
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Buku</th>
                        <th>User</th>
                        <th>Anggota</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingLoans as $loan)
                    <tr>
                        <td><strong>#{{ $loan->id }}</strong></td>
                        <td>{{ Str::limit(($loan->book->title ?? 'N/A'), 30) }}</td>
                        <td>{{ $loan->user->name ?? 'Unknown' }}</td>
                        <td>{{ $loan->member_name }}</td>
                        <td>{{ $loan->loan_date->format('d M Y') }}</td>
                        <td>{{ $loan->due_date->format('d M Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('loans.approve', $loan) }}" class="d-inline me-2">
                                @csrf
                                <button class="btn btn-success btn-sm">
                                    <i class="bi bi-check-lg"></i> Setuju
                                </button>
                            </form>
                            <form method="POST" action="{{ route('loans.reject', $loan) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Tolak peminjaman?')">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection

