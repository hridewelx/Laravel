@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>Add New Student</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gst_roll" class="form-label">GST Roll *</label>
                                <input type="text" class="form-control @error('gst_roll') is-invalid @enderror" 
                                       id="gst_roll" name="gst_roll" value="{{ old('gst_roll') }}" required>
                                @error('gst_roll')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit" class="form-label">Unit *</label>
                                <input type="text" class="form-control @error('unit') is-invalid @enderror" 
                                       id="unit" name="unit" value="{{ old('unit') }}" required>
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="candidate_name" class="form-label">Candidate Name *</label>
                        <input type="text" class="form-control @error('candidate_name') is-invalid @enderror" 
                               id="candidate_name" name="candidate_name" value="{{ old('candidate_name') }}" required>
                        @error('candidate_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="father_name" class="form-label">Father Name *</label>
                                <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                       id="father_name" name="father_name" value="{{ old('father_name') }}" required>
                                @error('father_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mother_name" class="form-label">Mother Name *</label>
                                <input type="text" class="form-control @error('mother_name') is-invalid @enderror" 
                                       id="mother_name" name="mother_name" value="{{ old('mother_name') }}" required>
                                @error('mother_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="quota" class="form-label">Quota *</label>
                        <input type="text" class="form-control @error('quota') is-invalid @enderror" 
                               id="quota" name="quota" value="{{ old('quota') }}" required>
                        @error('quota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo (Optional)</label>
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" name="photo" accept="image/*">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Bills Section -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Bills</h5>
                        </div>
                        <div class="card-body">
                            <div id="bills-container">
                                <div class="bill-item row mb-3">
                                    <div class="col-md-6">
                                        <input type="text" name="bills[0][bill_no]" class="form-control" placeholder="Bill No." required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="bills[0][amount]" class="form-control" placeholder="Amount" step="0.01" required>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="bills[0][status]" class="form-control">
                                            <option value="pending">Pending</option>
                                            <option value="paid">Paid</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="addBill()">+ Add Bill</button>
                        </div>
                    </div>

                    <!-- Subjects Section -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Subject Choices</h5>
                        </div>
                        <div class="card-body">
                            <div id="subjects-container">
                                <div class="subject-item row mb-3">
                                    <div class="col-md-8">
                                        <input type="text" name="subjects[0][name]" class="form-control" placeholder="Subject Name" required>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" name="subjects[0][choice]" class="form-control" placeholder="Choice Order" required>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="addSubject()">+ Add Subject</button>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Student</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
let billCount = 1;
let subjectCount = 1;

function addBill() {
    const container = document.getElementById('bills-container');
    const billHtml = `
        <div class="bill-item row mb-3">
            <div class="col-md-6">
                <input type="text" name="bills[${billCount}][bill_no]" class="form-control" placeholder="Bill No." required>
            </div>
            <div class="col-md-3">
                <input type="number" name="bills[${billCount}][amount]" class="form-control" placeholder="Amount" step="0.01" required>
            </div>
            <div class="col-md-2">
                <select name="bills[${billCount}][status]" class="form-control">
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.bill-item').remove()">Remove</button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', billHtml);
    billCount++;
}

function addSubject() {
    const container = document.getElementById('subjects-container');
    const subjectHtml = `
        <div class="subject-item row mb-3">
            <div class="col-md-8">
                <input type="text" name="subjects[${subjectCount}][name]" class="form-control" placeholder="Subject Name" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="subjects[${subjectCount}][choice]" class="form-control" placeholder="Choice Order" required>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.subject-item').remove()">Remove</button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', subjectHtml);
    subjectCount++;
}
</script>
@endsection
