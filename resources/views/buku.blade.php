@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">
        <i class="bi bi-book me-2 text-primary"></i>Daftar Buku
    </h2>

    @if(isset($isAdmin) && $isAdmin)
        <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addBookModal">
            <i class="bi bi-plus-circle me-1"></i>Tambah Buku
        </button>
    @endif
</div>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-3">

@foreach($books as $book)

<div class="col-12 col-md-6 col-lg-4">
    <div class="card h-100 shadow-sm border-0 hover-shadow" style="height: 350px;">

            @php
                $imageUrl = $book->image ? asset('img/books/' . $book->image) : 'https://via.placeholder.com/250x350/e3f2fd/5a67d8?text=' . urlencode(substr($book->title, 0, 8));
            @endphp
            <img src="{{ $imageUrl }}" class="card-img-top" style="height: 250px; object-fit: cover;" alt="{{ $book->title }}">

        <div class="card-body p-3">
            <h6 class="fw-bold mb-1">{{ Str::limit($book->title, 40) }}</h6>

            <div class="text-muted small mb-2">
                {{ $book->author }} • {{ $book->publisher }}
            </div>

            <div class="mb-2">
                <span class="badge bg-primary">{{ $book->category ?? 'Umum' }}</span>
                <span class="badge bg-secondary">{{ $book->year }}</span>
            </div>

            <div class="mb-3">
                @if($book->stock > 0)
                    <span class="badge bg-success">
                        Stok: {{ $book->stock }}
                    </span>
                @else
                    <span class="badge bg-danger">Habis</span>
                @endif
            </div>

            @if(isset($isAdmin) && $isAdmin)
            <div class="d-flex gap-2">
                <button class="btn btn-warning btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#editBook{{ $book->id }}">
                    <i class="bi bi-pencil"></i>
                </button>

                <form method="POST" action="/books/{{ $book->id }}/delete">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus buku ini?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
            @endif

        </div>
    </div>
</div>

@if(isset($isAdmin) && $isAdmin)

<!-- EDIT MODAL -->
<div class="modal fade" id="editBook{{ $book->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Buku</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="/books/{{ $book->id }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <input class="form-control mb-2" name="title" value="{{ $book->title }}" required>

                    <div class="row g-2">
                        <div class="col">
                            <input class="form-control" name="author" value="{{ $book->author }}" required>
                        </div>
                        <div class="col">
                            <input class="form-control" name="publisher" value="{{ $book->publisher }}" required>
                        </div>
                    </div>

                    <div class="row g-2 mt-2">
                        <div class="col">
                            <input type="number" class="form-control" name="year" value="{{ $book->year }}" required>
                        </div>
                        <div class="col">
                            <input type="number" class="form-control" name="stock" value="{{ $book->stock }}" required>
                        </div>
                    </div>

                    <input class="form-control mt-2" name="category" value="{{ $book->category }}">

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Gambar Buku</label>
                        @if($book->image)
                            <div class="mb-2">
                                <p class="text-muted small">Gambar saat ini:</p>
                                <img src="{{ asset('img/books/' . $book->image) }}" alt="{{ $book->title }}" style="max-width: 100px; max-height: 120px; border-radius: 3px;">
                            </div>
                        @endif
                        <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewImageEdit{{ $book->id }}(event)">
                        <small class="form-text text-muted d-block mt-1">Format: JPEG, PNG, JPG, GIF. Maks: 2MB</small>
                        <div id="preview{{ $book->id }}" style="display: none; margin-top: 10px;">
                            <img id="previewImg{{ $book->id }}" src="" alt="Preview" style="max-width: 100px; max-height: 120px; border-radius: 3px;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
function previewImageEdit{{ $book->id }}(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg{{ $book->id }}').src = e.target.result;
            document.getElementById('preview{{ $book->id }}').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}
</script>

@endif

@endforeach

</div>

@if(isset($isAdmin) && $isAdmin)

<!-- ADD MODAL -->
<div class="modal fade" id="addBookModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Buku</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">
                    <input class="form-control mb-2" name="title" placeholder="Judul" required>

                    <div class="row g-2">
                        <div class="col">
                            <input class="form-control" name="author" placeholder="Pengarang" required>
                        </div>
                        <div class="col">
                            <input class="form-control" name="publisher" placeholder="Penerbit" required>
                        </div>
                    </div>

                    <div class="row g-2 mt-2">
                        <div class="col">
                            <input class="form-control" name="year" placeholder="Tahun" required>
                        </div>
                        <div class="col">
                            <input class="form-control" name="stock" value="1" required>
                        </div>
                    </div>

                    <input class="form-control mt-2" name="category" placeholder="Kategori">

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Gambar Buku</label>
                        <input type="file" class="form-control" name="image" id="imageInputAdd" accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewImageAdd(event)">
                        <small class="form-text text-muted d-block mt-1">Format: JPEG, PNG, JPG, GIF. Maks: 2MB</small>
                        <div id="previewAdd" style="display: none; margin-top: 10px;">
                            <img id="previewImgAdd" src="" alt="Preview" style="max-width: 100px; max-height: 120px; border-radius: 3px;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success">Tambah</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
function previewImageAdd(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImgAdd').src = e.target.result;
            document.getElementById('previewAdd').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}
</script>

@endif

<a href="/dashboard" class="btn btn-outline-secondary mt-3">
    <i class="bi bi-house"></i> Dashboard
</a>

@endsection