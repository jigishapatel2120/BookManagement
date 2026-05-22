@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            Books Library
        </h2>
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            + Add Book
        </a>
    </div>
    <div class="card custom-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Cover</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Price</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" width="60" height="80">
                                </td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>₹{{ $book->price }}</td>
                                <td>{{ $book->publication_date->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('books.destroy', $book) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Delete Book?')" class="btn btn-danger btn-sm">
                                            Delete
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
@endsection
