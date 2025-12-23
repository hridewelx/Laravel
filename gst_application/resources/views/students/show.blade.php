@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h3>Student Details</h3>
                <div>
                    <a href="{{ route('admission-slip.view', $student->id) }}" class="btn btn-warning btn-sm text-dark">View Slip</a>
                    <a href="{{ route('admission-slip.download', $student->id) }}" class="btn btn-success btn-sm text-white">Download PDF</a>
                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-info btn-sm text-white">Edit</a>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3">
                        @if($student->photo_path)
                            <img src="{{ asset('storage/' . $student->photo_path) }}" alt="Photo" class="img-fluid rounded border">
                        @else
                            <div class="bg-light p-5 text-center rounded border">
                                <p class="text-muted">No Photo</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <table class="table table-borderless">
                            <tr>
                                <th>GST Roll:</th>
                                <td>{{ $student->gst_roll }}</td>
                            </tr>
                            <tr>
                                <th>Candidate Name:</th>
                                <td>{{ $student->candidate_name }}</td>
                            </tr>
                            <tr>
                                <th>Father Name:</th>
                                <td>{{ $student->father_name }}</td>
                            </tr>
                            <tr>
                                <th>Mother Name:</th>
                                <td>{{ $student->mother_name }}</td>
                            </tr>
                            <tr>
                                <th>Unit:</th>
                                <td>{{ $student->unit }}</td>
                            </tr>
                            <tr>
                                <th>Quota:</th>
                                <td>{{ $student->quota }}</td>
                            </tr>
                            <tr>
                                <th>Last Modified:</th>
                                <td>{{ $student->last_modified ? $student->last_modified->format('Y-m-d H:i:s') : 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Bills Section -->
                <div class="card mt-4">
                    <div class="card-header bg-secondary text-white">
                        <h5>Bills</h5>
                    </div>
                    <div class="card-body">
                        @if($student->bills->isEmpty())
                            <p class="text-muted">No bills added yet.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Bill No.</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($student->bills as $bill)
                                            <tr>
                                                <td>{{ $bill->bill_no }}</td>
                                                <td>{{ number_format($bill->amount, 2) }}</td>
                                                <td>
                                                    @if($bill->status === 'paid')
                                                        <span class="badge bg-success">Paid</span>
                                                    @else
                                                        <span class="badge bg-warning">Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                <strong>Total Bills:</strong> {{ $student->bills->count() }}
                                <br>
                                <strong>Total Amount:</strong> {{ number_format($student->bills->sum('amount'), 2) }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Subjects Section -->
                <div class="card mt-4">
                    <div class="card-header bg-secondary text-white">
                        <h5>Subject Choice Order</h5>
                    </div>
                    <div class="card-body">
                        @if($student->subjects->isEmpty())
                            <p class="text-muted">No subjects added yet.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Subject</th>
                                            <th>Choice</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($student->subjects->sortBy('choice_order') as $subject)
                                            <tr>
                                                <td>{{ $subject->subject_name }}</td>
                                                <td>{{ $subject->choice_order }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
