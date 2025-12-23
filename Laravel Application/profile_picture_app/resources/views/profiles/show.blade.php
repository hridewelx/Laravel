@extends('layout')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card overflow-hidden">
                <div class="bg-primary p-5 text-center position-relative"
                    style="background: linear-gradient(45deg, #6c5ce7, #a29bfe);">
                    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-n5">
                        <img src="{{ asset($profile->profile_picture) }}" alt="{{ $profile->name }}"
                            class="rounded-circle profile-img bg-white" style="width: 150px; height: 150px;">
                    </div>
                </div>
                <div class="card-body pt-5 mt-4 text-center">
                    <h3 class="fw-bold">{{ $profile->name ?: 'Anonymous User' }}</h3>
                    <p class="text-muted"><i class="far fa-clock me-1"></i> Member since
                        {{ $profile->created_at->format('M d, Y') }}</p>

                    <hr class="my-4 w-50 mx-auto opacity-25">

                    <div class="row text-center">
                        <div class="col-12">
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-normal">Profile ID:
                                #{{ $profile->id }}</span>
                        </div>
                    </div>

                    <div class="mt-4 mb-3">
                        <a href="{{ route('profiles.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-arrow-left me-1"></i> Back to Gallery
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection