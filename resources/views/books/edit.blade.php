@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Edit Book</h2>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to list</a>
        </div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card">
            <div class="card-body">
                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step=".01" name="price" class="form-control" value="{{ old('price', $book->price) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Publication Date</label>
                        <input type="date" name="publication_date" class="form-control" value="{{ old('publication_date', $book->publication_date->format('Y-m-d')) }}">
                    </div>
                    <div class="mb-3">
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $book->cover_image) }}" width="120" class="img-thumbnail">
                        </div>
                        <input type="file" name="cover_image" class="form-control">
                    </div>
                    <button class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
