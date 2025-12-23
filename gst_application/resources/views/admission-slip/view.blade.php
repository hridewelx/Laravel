@extends('layouts.app')

@section('title', 'Admission Slip - ' . $student->gst_roll)

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between mb-4">
            <h2>Admission Acknowledgement Slip</h2>
            <div>
                <a href="{{ route('admission-slip.print', $student) }}" class="btn btn-warning" onclick="window.print()">Print</a>
                <a href="{{ route('admission-slip.download', $student) }}" class="btn btn-success">Download PDF</a>
                <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <div class="card" style="border: 2px solid #333;">
            <div class="card-body">
                <div style="text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 20px;">
                    <h4 style="margin: 0; font-weight: bold;">Undergraduate Admission 2021-22</h4>
                    <h3 style="margin: 10px 0 0 0; font-weight: bold;">Acknowledgement Slip</h3>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                    <div>
                        <div style="border: 2px solid #000; padding: 10px; display: inline-block;">
                            <span style="font-weight: bold; margin-right: 10px;">UNIT</span>
                            <span style="border: 1px solid #000; padding: 5px 10px; display: inline-block;">{{ $student->unit }}</span>
                        </div>
                    </div>
                    <div>
                        <span style="font-weight: bold; margin-right: 10px;">GST ROLL:</span>
                        <span style="border: 1px solid #000; padding: 5px 10px; display: inline-block; letter-spacing: 5px;">
                            @foreach(str_split($student->gst_roll) as $char)
                                <span style="display: inline-block; width: 25px; text-align: center; border-right: 1px solid #000;">{{ $char }}</span>
                            @endforeach
                        </span>
                    </div>
                </div>

                <div style="margin: 30px 0;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width: 60%; padding: 5px 0;">
                                <p style="margin: 5px 0;"><strong>Candidate :</strong> {{ strtoupper($student->candidate_name) }}</p>
                                <p style="margin: 5px 0;"><strong>Father :</strong> {{ strtoupper($student->father_name) }}</p>
                                <p style="margin: 5px 0;"><strong>Mother :</strong> {{ strtoupper($student->mother_name) }}</p>
                                <p style="margin: 5px 0;"><strong>Quota :</strong> {{ strtoupper($student->quota) }}</p>
                                <p style="margin: 5px 0;"><strong>Last Modified :</strong> {{ $student->last_modified ? $student->last_modified->format('Y-m-d H:i:s') : 'N/A' }}</p>
                            </td>
                            <td style="width: 40%; text-align: center; padding: 0 20px;">
                                @if($student->photo_path)
                                    <img src="{{ asset('storage/' . $student->photo_path) }}" alt="Photo" style="max-width: 120px; max-height: 150px; border: 1px solid #000;">
                                @else
                                    <div style="width: 120px; height: 150px; border: 1px solid #000; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                        <span style="color: #999;">No Photo</span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Bills Section -->
                @if($student->bills->isNotEmpty())
                    <div style="margin-top: 30px; margin-bottom: 20px; border-top: 2px solid #000; padding-top: 15px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #f0f0f0; border: 1px solid #000;">
                                    <th style="border: 1px solid #000; padding: 10px; text-align: center;"><strong>Bill No.</strong></th>
                                    <th style="border: 1px solid #000; padding: 10px; text-align: center;"><strong>Amount</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->bills as $bill)
                                    <tr style="border: 1px solid #000;">
                                        <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $bill->bill_no }}</td>
                                        <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ number_format($bill->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- Subjects Section -->
                @if($student->subjects->isNotEmpty())
                    <div style="margin-top: 30px; border-top: 2px solid #000; padding-top: 15px;">
                        <h5 style="text-align: center; margin-bottom: 15px; font-weight: bold;">Subject Choice Order</h5>
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #f0f0f0; border: 1px solid #000;">
                                    <th style="border: 1px solid #000; padding: 10px; text-align: center;"><strong>Subject</strong></th>
                                    <th style="border: 1px solid #000; padding: 10px; text-align: center;"><strong>Choice</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->subjects->sortBy('choice_order') as $subject)
                                    <tr style="border: 1px solid #000;">
                                        <td style="border: 1px solid #000; padding: 8px;">{{ $subject->subject_name }}</td>
                                        <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $subject->choice_order }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div style="margin-top: 30px; border-top: 2px solid #000; padding-top: 20px;">
                    <div style="background-color: #f9f9f9; padding: 15px; border: 1px solid #000; margin-bottom: 20px;">
                        <strong>Payment Instruction:</strong>
                        <p>Pay your bill using DBBL Mobile banking (Rocket). Please visit "Payment Instruction" page on the website for detail instruction.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style media="print">
    body {
        margin: 0;
        padding: 10px;
    }
    .navbar, footer, .btn, .d-flex {
        display: none !important;
    }
    .card {
        box-shadow: none !important;
        page-break-inside: avoid;
    }
</style>
@endsection
