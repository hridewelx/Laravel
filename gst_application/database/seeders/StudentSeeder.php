<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Bill;
use App\Models\Subject;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample student data
        $student = Student::create([
            'gst_roll' => '1000002',
            'candidate_name' => 'SUMAIYA RAHMAN OISHY',
            'father_name' => 'MD.MAHFUZUR RAHMAN',
            'mother_name' => 'PARVIN RAHMAN',
            'unit' => 'A',
            'quota' => 'FFQ-GC',
            'last_modified' => now(),
        ]);

        // Add bills
        Bill::create([
            'student_id' => $student->id,
            'bill_no' => '1000023',
            'amount' => 500,
            'status' => 'pending',
        ]);

        Bill::create([
            'student_id' => $student->id,
            'bill_no' => '1000022',
            'amount' => 1000,
            'status' => 'paid',
        ]);

        // Add subjects
        $subjects = [
            ['name' => 'Mathematics', 'choice' => 1],
            ['name' => 'Management', 'choice' => 4],
            ['name' => 'Social Work', 'choice' => 6],
            ['name' => 'Fisheries', 'choice' => 5],
            ['name' => 'Computer Science and Engineering', 'choice' => 2],
            ['name' => 'Electrical and Electronics Engineering', 'choice' => 3],
        ];

        foreach ($subjects as $subject) {
            Subject::create([
                'student_id' => $student->id,
                'subject_name' => $subject['name'],
                'choice_order' => $subject['choice'],
            ]);
        }
    }
}
