@else
<div class="card shadow-sm border-0">
    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($books as $index => $book)
<tr>

                        <td><strong>{{ $index + 1 }}</strong></td>

                        <td>
                            @php
                                $thumbUrl = $book->image ? asset('img/books/' . $book->image) : 'https://via.placeholder.com/60x80/eee/666?text=?';
                            @endphp
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $thumbUrl }}" style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px;" alt="{{ $book->title }}">
                                <div>
                                    <div class="fw-semibold text-dark">
                                        {{ Str::limit($book->title, 25) }}
                                    </div>
                                    @if(strlen($book->title) > 25)
                                        <small class="text-muted">
                                            {{ Str::substr($book->title, 25) }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td>{{ $book->author }}</td>
                        <td>{{ $book->publisher }}</td>

                        <td>
                            <span class="badge bg-light text-dark">
                                {{ $book->year }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $book->category ?? 'Umum' }}
                            </span>
                        </td>

                        <td>
                            @if($book->stock > 5)
                                <span class="badge bg-success">
                                    {{ $book->stock }}
                                </span>
                            @elseif($book->stock > 0)
                                <span class="badge bg-warning text-dark">
                                    {{ $book->stock }}
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Habis
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">

                                <a href="{{ route('books.show', $book) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('books.edit', $book) }}"
                                   class="btn btn-sm btn-outline-warning"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('books.destroy', $book) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus buku {{ $book->title }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

    @if(method_exists($books, 'links'))
    <div class="card-footer bg-light">
        {{ $books->links() }}
    </div>
    @endif

</div>
@endif