@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <div class="card">
        <div class="title">
            <h1>Detail Buku</h1>
            <div>
                <a class="btn btn-secondary" href="{{ route('books.edit', $book) }}">Edit</a>
                <a class="btn btn-secondary" href="{{ route('books.index') }}">Kembali</a>
            </div>
        </div>

        <table>
            <tbody>
                <tr>
                    <th>Judul</th>
                    <td>{{ $book->title }}</td>
                </tr>
                <tr>
                    <th>Penulis</th>
                    <td>{{ $book->author }}</td>
                </tr>
                <tr>
                    <th>Penerbit</th>
                    <td>{{ $book->publisher ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Terbit</th>
                    <td>{{ $book->published_at?->format('d M Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <th>ISBN</th>
                    <td>{{ $book->isbn ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $book->category ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Lokasi Rak</th>
                    <td>{{ $book->shelf_location ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status Pinjam</th>
                    <td>
                        <span class="badge {{ $book->loan_status }}">
                            {{ ucfirst($book->loan_status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $book->stock }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $book->description ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
