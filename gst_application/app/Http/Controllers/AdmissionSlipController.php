<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdmissionSlipController extends Controller
{
    public function view($id)
    {
        $student = Student::with('bills', 'subjects')->findOrFail($id);
        return view('admission-slip.view', compact('student'));
    }

    public function downloadPdf($id)
    {
        $student = Student::with('bills', 'subjects')->findOrFail($id);
        
        $pdf = Pdf::loadView('admission-slip.pdf', compact('student'))
                  ->setPaper('a4', 'portrait')
                  ->setOption('isHtml5ParserEnabled', true)
                  ->setOption('isRemoteEnabled', true)
                  ->setOption('defaultFont', 'sans-serif');

        return $pdf->download('admission-slip-' . $student->gst_roll . '.pdf');
    }

    public function print($id)
    {
        $student = Student::with('bills', 'subjects')->findOrFail($id);
        return view('admission-slip.print', compact('student'));
    }
}
