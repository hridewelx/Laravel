<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admission Slip - {{ $student->gst_roll }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px;
            background-color: #fff;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 30px;
            background-color: white;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        .header h4 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header h3 {
            margin: 10px 0 0 0;
            font-size: 18px;
            font-weight: bold;
        }
        .title-row {
            width: 100%;
            margin-bottom: 20px;
            margin-top: 20px;
        }
        .unit-box {
            border: 2px solid #000;
            padding: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .gst-roll-container {
            text-align: right;
            float: right;
        }
        .gst-label {
            font-weight: bold;
            margin-right: 10px;
        }
        .gst-boxes {
            display: inline-block;
            border: 1px solid #000;
        }
        .gst-box {
            width: 25px;
            height: 25px;
            border-right: 1px solid #000;
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            line-height: 25px;
            font-weight: bold;
        }
        .student-info {
            width: 100%;
            margin: 30px 0;
        }
        .student-details {
            width: 65%;
            float: left;
            padding-right: 20px;
        }
        .student-details p {
            margin: 8px 0;
            font-size: 13px;
        }
        .student-photo {
            width: 30%;
            float: right;
            text-align: center;
        }
        .photo-placeholder {
            width: 120px;
            height: 150px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            background-color: #f5f5f5;
            color: #999;
        }
        .photo-img {
            max-width: 120px;
            max-height: 150px;
            border: 1px solid #000;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        td {
            font-size: 13px;
            text-align: center;
        }
        .section-title {
            font-weight: bold;
            font-size: 14px;
            margin-top: 30px;
            margin-bottom: 15px;
            text-align: center;
            border-top: 2px solid #000;
            padding-top: 15px;
        }
        .payment-box {
            background-color: #f9f9f9;
            padding: 15px;
            border: 1px solid #000;
            margin-top: 30px;
            margin-bottom: 20px;
            font-size: 12px;
        }
        .payment-box strong {
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h4>Undergraduate Admission 2021-22</h4>
            <h3>Acknowledgement Slip</h3>
        </div>

        <!-- Title Row -->
        <table style="width: 100%; margin-bottom: 20px; margin-top: 20px;">
            <tr>
                <td style="width: 50%;">
                    <div class="unit-box">
                        <span>UNIT: </span>
                        <span style="border: 1px solid #000; padding: 5px 10px; display: inline-block;">{{ $student->unit }}</span>
                    </div>
                </td>
                <td style="width: 50%; text-align: right;">
                    <span class="gst-label">GST ROLL:</span>
                    <span style="border: 1px solid #000; padding: 5px; display: inline-block; letter-spacing: 3px;">{{ $student->gst_roll }}</span>
                </td>
            </tr>
        </table>

        <!-- Student Information -->
        <table style="width: 100%; margin: 30px 0;">
            <tr>
                <td style="width: 65%; vertical-align: top;">
                    <p style="margin: 8px 0; font-size: 13px;"><strong>Candidate :</strong> {{ strtoupper($student->candidate_name) }}</p>
                    <p style="margin: 8px 0; font-size: 13px;"><strong>Father :</strong> {{ strtoupper($student->father_name) }}</p>
                    <p style="margin: 8px 0; font-size: 13px;"><strong>Mother :</strong> {{ strtoupper($student->mother_name) }}</p>
                    <p style="margin: 8px 0; font-size: 13px;"><strong>Quota :</strong> {{ strtoupper($student->quota) }}</p>
                    <p style="margin: 8px 0; font-size: 13px;"><strong>Last Modified :</strong> {{ $student->last_modified ? $student->last_modified->format('Y-m-d H:i:s') : 'N/A' }}</p>
                </td>
                <td style="width: 35%; text-align: center; vertical-align: top;">
                    @if($student->photo_path && file_exists(storage_path('app/public/' . $student->photo_path)))
                        <img src="{{ storage_path('app/public/' . $student->photo_path) }}" alt="Photo" style="max-width: 120px; max-height: 150px; border: 1px solid #000;">
                    @else
                        <div style="width: 120px; height: 150px; border: 1px solid #000; margin: 0 auto; padding-top: 65px; background-color: #f5f5f5; color: #999;">No Photo</div>
                    @endif
                </td>
            </tr>
        </table>

        <!-- Bills Table -->
        @if($student->bills->isNotEmpty())
            <div class="section-title">Bills</div>
            <table>
                <thead>
                    <tr>
                        <th>Bill No.</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($student->bills as $bill)
                        <tr>
                            <td>{{ $bill->bill_no }}</td>
                            <td>{{ number_format($bill->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Subjects Table -->
        @if($student->subjects->isNotEmpty())
            <div class="section-title">Subject Choice Order</div>
            <table>
                <thead>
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
        @endif

        <!-- Payment Instructions -->
        <div class="payment-box">
            <strong>Payment Instruction:</strong>
            <p>Pay your bill using DBBL Mobile banking (Rocket). Please visit "Payment Instruction" page on the website for detail instruction.</p>
        </div>
    </div>
</body>
</html>
