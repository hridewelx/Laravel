@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>Edit Student</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="gst_roll" class="form-label">GST Roll *</label>
                        <input type="text" class="form-control" id="gst_roll" name="gst_roll" 
                               value="{{ $student->gst_roll }}" disabled>
                        <small class="text-muted">GST Roll cannot be changed</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit" class="form-label">Unit *</label>
                                <input type="text" class="form-control @error('unit') is-invalid @enderror" 
                                       id="unit" name="unit" value="{{ $student->unit }}" required>
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quota" class="form-label">Quota *</label>
                                <input type="text" class="form-control @error('quota') is-invalid @enderror" 
                                       id="quota" name="quota" value="{{ $student->quota }}" required>
                                @error('quota')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="candidate_name" class="form-label">Candidate Name *</label>
                        <input type="text" class="form-control @error('candidate_name') is-invalid @enderror" 
                               id="candidate_name" name="candidate_name" value="{{ $student->candidate_name }}" required>
                        @error('candidate_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="father_name" class="form-label">Father Name *</label>
                                <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                       id="father_name" name="father_name" value="{{ $student->father_name }}" required>
                                @error('father_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mother_name" class="form-label">Mother Name *</label>
                                <input type="text" class="form-control @error('mother_name') is-invalid @enderror" 
                                       id="mother_name" name="mother_name" value="{{ $student->mother_name }}" required>
                                @error('mother_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo (Optional)</label>
                        @if($student->photo_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $student->photo_path) }}" alt="Current Photo" style="max-width: 150px;" class="img-thumbnail">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" name="photo" accept="image/*">
                        <small class="text-muted">Leave blank to keep current photo</small>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Student</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
