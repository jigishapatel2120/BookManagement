@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="card custom-card">
            <div class="card-header bg-primary text-white">
                <h3>Add New Book</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Author</label>
                            <input type="text" name="author" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Price</label>
                            <input type="number" name="price" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Publication Date</label>
                            <input type="date" name="publication_date" class="form-control">
                        </div>
                        <div class="col-12 mb-3">
                            <label>Book Cover</label>
                            <input type="file" name="cover_image" class="form-control">
                        </div>
                    </div>
                    <button class="btn btn-success">
                        Save Book
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
