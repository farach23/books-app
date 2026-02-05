@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    <div class="card">
        <div class="title">
            <h1>Daftar Buku</h1>
            <a class="btn" href="{{ route('books.create') }}">Tambah Buku</a>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Lokasi Rak</th>
                    <th>Status</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category ?? '-' }}</td>
                        <td>{{ $book->shelf_location ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $book->loan_status }}">
                                {{ ucfirst($book->loan_status) }}
                            </span>
                        </td>
                        <td>{{ $book->stock }}</td>
                        <td>
                            <a class="btn btn-secondary" href="{{ route('books.show', $book) }}">Detail</a>
                            <a class="btn btn-secondary" href="{{ route('books.edit', $book) }}">Edit</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn" type="submit" onclick="return confirm('Hapus buku ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            {{ $books->links() }}
        </div>
    </div>
@endsection
