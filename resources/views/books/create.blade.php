@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div class="card">
        <div class="title">
            <h1>Tambah Buku</h1>
            <a class="btn btn-secondary" href="{{ route('books.index') }}">Kembali</a>
        </div>

        <form action="{{ route('books.store') }}" method="POST">
            @csrf
            @include('books._form', ['book' => null])
            <div style="margin-top: 16px;">
                <button class="btn" type="submit">Simpan</button>
            </div>
        </form>
    </div>
@endsection
