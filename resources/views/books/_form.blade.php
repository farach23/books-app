@if ($errors->any())
    <div class="errors">
        <strong>Periksa kembali input Anda:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-grid">
    <div class="form-group">
        <label for="title">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $book->title ?? '') }}" required>
    </div>
    <div class="form-group">
        <label for="author">Penulis</label>
        <input id="author" name="author" type="text" value="{{ old('author', $book->author ?? '') }}" required>
    </div>
    <div class="form-group">
        <label for="publisher">Penerbit</label>
        <input id="publisher" name="publisher" type="text" value="{{ old('publisher', $book->publisher ?? '') }}">
    </div>
    <div class="form-group">
        <label for="published_at">Tanggal Terbit</label>
        <input id="published_at" name="published_at" type="date" value="{{ old('published_at', optional($book->published_at ?? null)->format('Y-m-d')) }}">
    </div>
    <div class="form-group">
        <label for="isbn">ISBN</label>
        <input id="isbn" name="isbn" type="text" value="{{ old('isbn', $book->isbn ?? '') }}">
    </div>
    <div class="form-group">
        <label for="stock">Stok</label>
        <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $book->stock ?? 0) }}">
    </div>
    <div class="form-group">
        <label for="category">Kategori</label>
        <input id="category" name="category" type="text" value="{{ old('category', $book->category ?? '') }}">
    </div>
    <div class="form-group">
        <label for="shelf_location">Lokasi Rak</label>
        <input id="shelf_location" name="shelf_location" type="text" value="{{ old('shelf_location', $book->shelf_location ?? '') }}">
    </div>
    <div class="form-group">
        <label for="loan_status">Status Pinjam</label>
        <select id="loan_status" name="loan_status" required>
            @foreach ($loanStatuses as $value => $label)
                <option value="{{ $value }}" @selected(old('loan_status', $book->loan_status ?? 'available') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group full">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description">{{ old('description', $book->description ?? '') }}</textarea>
    </div>
</div>
