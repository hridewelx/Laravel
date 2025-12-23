@extends('layout')

@section('content')
    <div class="row">
        <div class="col-lg-12">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary fw-bold"><i class="fas fa-list-alt me-2"></i>Book List</h2>
                <a class="btn btn-primary" href="{{ route('books.create') }}">
                    <i class="fas fa-plus me-1"></i> Create New Book
                </a>
            </div>

            @if ($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-1"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    @if($books->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">No</th>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Published Date</th>
                                        <th>Genre</th>
                                        <th class="text-end pe-4" width="200px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($books as $book)
                                        <tr>
                                            <td class="ps-4">{{ $book->id }}</td>
                                            <td class="fw-bold text-dark">{{ $book->title }}</td>
                                            <td>{{ $book->author }}</td>
                                            <td><span class="badge bg-secondary">{{ $book->published_date }}</span></td>
                                            <td>{{ $book->genre }}</td>
                                            <td class="text-end pe-4">
                                                <form action="{{ route('books.destroy', $book->id) }}" method="POST">

                                                    <a class="btn btn-sm btn-info text-white"
                                                        href="{{ route('books.show', $book->id) }}" title="Show">
                                                        <i class="fas fa-eye"></i>
                                                    </a>

                                                    <a class="btn btn-sm btn-warning text-white"
                                                        href="{{ route('books.edit', $book->id) }}" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this book?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-book-open fa-3x text-muted"></i>
                            </div>
                            <h4 class="text-muted">No books found</h4>
                            <p class="text-muted">Get started by creating a new book.</p>
                            <a href="{{ route('books.create') }}" class="btn btn-primary mt-2">
                                <i class="fas fa-plus me-1"></i> Add Your First Book
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection