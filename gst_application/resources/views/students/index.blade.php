@extends('layouts.app')

@section('title', 'Students List')

@section('styles')
<style>
    .btn-group .btn {
        margin: 0 !important;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    .action-buttons {
        white-space: nowrap;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Students</h1>
            <a href="{{ route('students.create') }}" class="btn btn-primary">Add New Student</a>
        </div>

        @if($students->isEmpty())
            <div class="alert alert-info">
                No students found. <a href="{{ route('students.create') }}">Create one now</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>GST Roll</th>
                            <th>Candidate Name</th>
                            <th>Father Name</th>
                            <th>Unit</th>
                            <th>Quota</th>
                            <th>Bills</th>
                            <th>Subjects</th>
                            <th style="min-width: 350px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td><strong>{{ $student->gst_roll }}</strong></td>
                                <td>{{ $student->candidate_name }}</td>
                                <td>{{ $student->father_name }}</td>
                                <td>{{ $student->unit }}</td>
                                <td>{{ $student->quota }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $student->bills->count() }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $student->subjects->count() }}</span>
                                </td>
                                <td class="action-buttons">
                                    <div class="btn-group" role="group" aria-label="Student actions">
                                        <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info text-white" title="View Details">View</a>
                                        <a href="{{ route('admission-slip.view', $student->id) }}" class="btn btn-sm btn-warning text-dark" title="View Admission Slip">Slip</a>
                                        <a href="{{ route('admission-slip.download', $student->id) }}" class="btn btn-sm btn-success text-white" title="Download PDF">PDF</a>
                                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-primary text-white" title="Edit Student">Edit</a>
                                    </div>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline-block ms-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete Student" onclick="return confirm('Are you sure you want to delete this student? This action cannot be undone.')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
