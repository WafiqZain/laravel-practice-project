<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentReportController extends Controller
{
    public function generate()
    {
        $students = Student::with(['department', 'courses'])
            ->orderBy('id')
            ->get();
        
        $pdf = Pdf::loadView('reports.students', compact('students'));

        return $pdf->download('student-report.pdf');
    }
}
