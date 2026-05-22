@extends('layouts.app')
@section('content')
<x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-2xl text-gray-800">
            Book Dashboard
        </h2>
        <a href="{{ route('books.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Add Book
        </a>
    </div>
</x-slot>
<div class="d-flex justify-content-between mb-3">
    <h2>Dashboard</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        Add Book
    </a>
</div>
<form method="GET" action="{{ route('dashboard') }}" class="row mb-4">
    <div class="col-md-4">
        <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control"
            placeholder="Min Price">
    </div>
    <div class="col-md-4">
        <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control"
            placeholder="Max Price">
    </div>
    <div class="col-md-4">
        <button class="btn btn-success">
            Filter
        </button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Publication Date</th>
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/' . $book->cover_image) }}" width="70" height="70">
                        </td>
                        <td>
                            <a href="#" data-bs-toggle="tooltip"
                                title="
                                Author: {{ $book->author }}
                                Price: ₹{{ $book->price }}
                            ">
                                {{ $book->title }}
                            </a>
                        </td>
                        <td>
                            {{ $book->author }}
                        </td>
                        <td>
                            ₹{{ $book->price }}
                        </td>
                        <td>
                            {{ $book->publication_date->format('d M Y') }}
                        </td>
                        <td>
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('books.destroy', $book->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this book?')" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No Books Found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">
    {{ $books->links() }}
</div>
<div class="alert alert-info mt-4">
    <strong>Total Book Price:</strong>
    ₹{{ $totalPrice }}
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@endsection
