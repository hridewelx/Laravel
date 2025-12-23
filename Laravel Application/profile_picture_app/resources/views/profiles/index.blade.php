@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-0">User Gallery</h2>
            <p class="text-muted">Explore the community profiles.</p>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($profiles as $profile)
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3 position-relative d-inline-block">
                            <img src="{{ asset($profile->profile_picture) }}" alt="{{ $profile->name }}"
                                class="rounded-circle profile-img" style="width: 120px; height: 120px;">
                        </div>
                        <h5 class="card-title fw-bold mb-0 text-dark">{{ $profile->name ?: 'Anonymous User' }}</h5>
                        <p class="card-text text-muted small">Joined {{ $profile->created_at->diffForHumans() }}</p>
                        <a href="{{ route('profiles.show', $profile->id) }}"
                            class="btn btn-outline-primary btn-sm rounded-pill px-4 mt-2">View Profile</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-images fa-3x text-secondary opacity-50"></i>
                </div>
                <h4 class="text-muted">No profiles yet.</h4>
                <a href="{{ route('profiles.create') }}" class="btn btn-primary mt-3 rounded-pill px-4">Upload First Photo</a>
            </div>
        @endforelse
    </div>
@endsection