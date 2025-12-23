@extends('layout')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 card-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Add New Book</h5>
                    <a class="btn btn-sm btn-light text-primary fw-bold" href="{{ route('books.index') }}">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong><i class="fas fa-exclamation-triangle me-1"></i> Whoops!</strong> There were some problems
                            with your input.<br><br>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('books.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="text" name="title" class="form-control" id="title" placeholder="Book Title"
                                        value="{{ old('title') }}">
                                    <label for="title">Book Title</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="text" name="author" class="form-control" id="author"
                                        placeholder="Author Name" value="{{ old('author') }}">
                                    <label for="author">Author Name</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" name="published_date" class="form-control" id="published_date"
                                        placeholder="Published Date" value="{{ old('published_date') }}">
                                    <label for="published_date">Published Date</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="genre" class="form-control" id="genre" placeholder="Genre"
                                        value="{{ old('genre') }}">
                                    <label for="genre">Genre</label>
                                </div>
                            </div>

                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn btn-primary px-4 fw-bold">
                                    <i class="fas fa-save me-1"></i> Save Book
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection