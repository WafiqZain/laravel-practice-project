<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Department;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();

        $totalDepartments = Department::count();

        $totalCourses = Course::count();

        $departmentStats = Department::withCount('students')->get();

        return view('dashboard', compact (
            'totalStudents',
            'totalDepartments',
            'totalCourses',
            'departmentStats',
        ));
    }
}
