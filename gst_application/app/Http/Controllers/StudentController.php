<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Bill;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('bills', 'subjects')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gst_roll' => 'required|unique:students',
            'candidate_name' => 'required|string',
            'father_name' => 'required|string',
            'mother_name' => 'required|string',
            'unit' => 'required|string',
            'quota' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $validated['photo_path'] = $path;
        }

        $validated['last_modified'] = now();
        $student = Student::create($validated);

        // Store bills
        if ($request->has('bills')) {
            foreach ($request->bills as $bill) {
                Bill::create([
                    'student_id' => $student->id,
                    'bill_no' => $bill['bill_no'],
                    'amount' => $bill['amount'],
                    'status' => $bill['status'] ?? 'pending',
                ]);
            }
        }

        // Store subjects
        if ($request->has('subjects')) {
            foreach ($request->subjects as $subject) {
                Subject::create([
                    'student_id' => $student->id,
                    'subject_name' => $subject['name'],
                    'choice_order' => $subject['choice'],
                ]);
            }
        }

        return redirect()->route('students.show', $student)->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        $student->load('bills', 'subjects');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('bills', 'subjects');
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'candidate_name' => 'required|string',
            'father_name' => 'required|string',
            'mother_name' => 'required|string',
            'unit' => 'required|string',
            'quota' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $validated['photo_path'] = $path;
        }

        $validated['last_modified'] = now();
        $student->update($validated);

        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
