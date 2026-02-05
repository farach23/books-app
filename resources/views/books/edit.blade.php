@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <div class="card">
        <div class="title">
            <h1>Edit Buku</h1>
            <a class="btn btn-secondary" href="{{ route('books.index') }}">Kembali</a>
        </div>

        <form action="{{ route('books.update', $book) }}" method="POST">
            @csrf
            @method('PUT')
            @include('books._form')
            <div style="margin-top: 16px;">
                <button class="btn" type="submit">Perbarui</button>
            </div>
        </form>
    </div>
@endsection
