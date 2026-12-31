<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use App\Models\Student;
use App\Models\Course;
use App\Models\ActivityLog;

class StudentController extends Controller
{
    //Display all students
    public function index(Request $request)
    {
        $query = Student::with(['department', 'courses']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $sort = $request->input('sort', 'id');

        $direction = $request->input('direction', 'asc');

        $allowedSorts = ['id', 'name', 'created_at'];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }

        $query->orderBy($sort, $direction);

        $students = $query->paginate(5);

        return view('students.index', compact('students'));
    }

    //Display registration form
    public function create()
    {
        return view('students.create');
    }

    //Save sumbitted student registration
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|max:20',
            'department_id' => 'required|exists:departments,id',
        ]);

        $student = Student::create($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'student_registered',
            'student_id' => $student->id,
            'student_name' => $student->name,
            'details' => 'New student registered',
        ]);

        return redirect()
            ->route('students.create')
            ->with('success', 'Student registered successfully!');
    }

    //Display the edit form
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }

    //Update student information
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|max:20',
            'department_id' => 'required|exists:departments,id',
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully!');
    }
    
    //Delete student registration
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student -> delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully');
    }

    //Edit courses
    public function editCourses($id)
    {
        $student = Student::with('courses')->findOrFail($id);

        $courses = Course::all();

        return view('students.courses', compact('student', 'courses'));
    }
    
    //Save edited courses
    public function updateCourses(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'courses' => ['nullable', 'array'],
            'courses.*' => ['exists:courses,id'],
        ]);

        $student->courses()->sync($validated['courses'] ?? []);

        return redirect()->route('students.index')
            ->with('success', 'Course enrolments updated successfully!');
    }

    public function export(Request $request)
    {
        $query = Student::with(['department', 'courses']);

        //Search by name or email
        if ($request->filled('search')) {
            $search=$request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        //Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        //Sorting the table content
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $allowedSorts = ['id', 'name', 'created_at'];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        if(!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }

        $query->orderBy($sort, $direction);

        $students = $query->get();

        return response()->streamDownload(function () use ($students) {
            
            $handle = fopen('php://output', 'w');

            //Helps Excel recognize UTF-8 text
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Name',
                'Email',
                'Phone',
                'Department',
                'Enrolled Courses',
                'Registration Date',
            ]);

            foreach ($students as $student) {
                fputcsv($handle, [
                    $student->id,
                    $student->name,
                    $student->email,
                    $student->phone,
                    $student->department?->name ?? 'Not assigned',
                    $student->courses->pluck('name')->implode(', '),
                    $student->created_at,
                ]);
            }

            fclose($handle);

        }, 'students.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function showImport()
    {
        return view('students.import');
    }

    public function import(Request $request)
    {
        $request -> validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = fopen($request->file('file')->getRealPath(), 'r');

        //skip the csv header
        fgetcsv($file);

        $imported = 0;
        $skipped = 0;

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($file)) !== false) {

                if (count($row) < 4) {
                    $skipped++;
                    continue;
                }

                $name = trim($row[0]);
                $email = trim($row[1]);
                $phone = trim($row[2]);
                $departmentId = trim($row[3]);

                if (
                    empty($name)  ||
                    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                    !is_numeric($departmentId) ||
                    !DB::table('departments')
                        ->where('id', $departmentId)
                        ->exists()
                ) {
                    $skipped++;
                    continue;
                }

                if (Student::where('email', $email)->exists()) {
                    $skipped++;
                    continue;
                }

                Student::create([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'department_id' => $departmentId,
                ]);

                $imported++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            fclose($file);

            throw $e;
        }

        fclose($file);

        return redirect()->route('students.index')
            ->with(
                'success',
                "$imported students imported successfully. $skipped rows skipped."
            );
    }

    public function trash()
    {
        $students = Student::onlyTrashed()->paginate(5);

        return view('students.trash', compact ('students'));
    }

    public function restore($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);

        $student->restore();

        return redirect()->route('students.trash')
            ->with('success', 'Student restored successfully.');
    }

    public function forceDelete($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);

        $student->forceDelete();

        return redirect()->route('students.trash')
            ->with('success', 'Student permanently deleted.');
    }
}