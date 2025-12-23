@extends('layout')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 card-title fw-bold"><i class="fas fa-book me-2"></i>Book Details</h5>
                    <a class="btn btn-sm btn-light text-info fw-bold" href="{{ route('books.index') }}">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-12 text-center mb-4">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 100px; height: 100px;">
                                <i class="fas fa-book-open fa-3x text-info"></i>
                            </div>
                            <h3 class="mt-3 fw-bold text-dark">{{ $book->title }}</h3>
                            <p class="text-muted fs-5">{{ $book->author }}</p>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <label class="text-uppercase fw-bold text-secondary small">Published Date</label>
                                <p class="fs-5 fw-bold mb-0 text-dark">
                                    <i class="far fa-calendar-alt me-2 text-info"></i>{{ $book->published_date }}
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <label class="text-uppercase fw-bold text-secondary small">Genre</label>
                                <p class="fs-5 fw-bold mb-0 text-dark">
                                    <i class="fas fa-tags me-2 text-info"></i>{{ $book->genre }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 text-end border-top pt-4">
                        <a class="btn btn-warning text-white px-4 fw-bold me-2" href="{{ route('books.edit', $book->id) }}">
                            <i class="fas fa-edit me-1"></i> Edit Book
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection