@extends('layouts.app')

@section('title', 'Edit ' . $book->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-pencil me-2 text-warning"></i>Edit Buku
                </h3>
                <a href="{{ route('books.show', $book) }}" class="btn btn-outline-info">
                    <i class="bi bi-eye me-1"></i>Detail
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   name="title" value="{{ old('title', $book->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pengarang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('author') is-invalid @enderror" 
                                   name="author" value="{{ old('author', $book->author) }}" required>
                            @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Penerbit <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                                   name="publisher" value="{{ old('publisher', $book->publisher) }}" required>
                            @error('publisher') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                   name="year" value="{{ old('year', $book->year) }}" min="1900" max="{{ now()->year + 5 }}" required>
                            @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                   name="stock" value="{{ old('stock', $book->stock) }}" min="0" required>
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select class="form-select @error('category') is-invalid @enderror" name="category">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Fiksi" {{ old('category', $book->category) == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                                <option value="Non-Fiksi" {{ old('category', $book->category) == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                                <option value="Pendidikan" {{ old('category', $book->category) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="Sains" {{ old('category', $book->category) == 'Sains' ? 'selected' : '' }}>Sains</option>
                                <option value="Lainnya" {{ old('category', $book->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Gambar Buku</label>
                            @if($book->image)
                                <div class="mb-3">
                                    <p class="text-muted small">Gambar saat ini:</p>
                                    <img src="{{ asset('img/books/' . $book->image) }}" alt="{{ $book->title }}" style="max-width: 150px; max-height: 200px; border-radius: 5px;">
                                </div>
                            @endif
                            <div class="input-group">
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       name="image" id="imageInput" accept="image/jpeg,image/png,image/jpg,image/gif">
                                <small class="form-text text-muted d-block mt-2">Format: JPEG, PNG, JPG, GIF. Ukuran maksimal: 2MB (Kosongkan jika tidak ingin mengubah)</small>
                            </div>
                            @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <p class="text-muted small">Preview gambar baru:</p>
                                <img id="previewImg" src="" alt="Preview" style="max-width: 150px; max-height: 200px; border-radius: 5px;">
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning flex-grow-1">
                            <i class="bi bi-check-circle me-2"></i>Update Buku
                        </button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
            <script>
                document.getElementById('imageInput').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            document.getElementById('previewImg').src = event.target.result;
                            document.getElementById('imagePreview').style.display = 'block';
                        };
                        reader.readAsDataURL(file);
                    } else {
                        document.getElementById('imagePreview').style.display = 'none';
                    }
                });
            </script>
        </div>
    </div>
</div>
@endsection

