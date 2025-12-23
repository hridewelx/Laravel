@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h3 class="fw-bold mb-4 text-center text-secondary">Upload Profile Picture</h3>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('profiles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="form-label text-muted small fw-bold text-uppercase">Display Name
                            (Optional)</label>
                        <input type="text" class="form-control form-control-lg bg-light" id="name" name="name"
                            placeholder="Enter your name">
                    </div>

                    <div class="mb-4">
                        <label for="profile_picture" class="form-label text-muted small fw-bold text-uppercase">Profile
                            Picture</label>
                        <input type="file" class="form-control form-control-lg" id="profile_picture" name="profile_picture"
                            accept="image/*" onchange="previewImage(event)">
                        <div class="form-text">Max size: 2MB. Supported: JPEG, PNG, GIF.</div>
                    </div>

                    <div class="text-center mb-4">
                        <img id="preview" src="#" alt="Image Preview" class="img-fluid rounded-circle d-none"
                            style="width: 150px; height: 150px; object-fit: cover;">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Upload Picture
                        </button>
                        <a href="{{ route('profiles.index') }}"
                            class="btn btn-link text-decoration-none mt-2 text-muted">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function () {
                var output = document.getElementById('preview');
                output.src = reader.result;
                output.classList.remove('d-none');
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection