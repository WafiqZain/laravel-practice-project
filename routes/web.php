<?php
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentReportController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//All guest route
Route::middleware('guest')->group(function() {
    
    //Display register page
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    //Submit registration
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

    //Display login page
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    //Submit login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

//All student route
Route::middleware('auth')->group(function () {

    //All students management here

    //Let users view the dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    //Display all students
    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    Route::middleware('admin')->group(function () {
        //Only Admin can access

        //Display registration form
        Route::get('/students/create', [StudentController::class, 'create'])
            ->name('students.create');

        //Process registration form
        Route::post('/students', [StudentController::class, 'store'])
            ->name('students.store');

        //Display edit form
        Route::get('students/{id}/edit', [StudentController::class, 'edit'])
            ->name('students.edit');

        //Process student update
        Route::put('students/{id}', [StudentController::class, 'update'])
            ->name('students.update');

        //Delete student registration
        Route::delete('/students/{id}', [StudentController::class, 'destroy'])
            ->middleware('admin')
            ->name('students.destroy');

        //Display edit student course
        Route::get('/students/{id}/courses', [StudentController::class, 'editCourses'])
            ->name('students.courses.edit');

        //Update edited student course
        Route::put('/students/{id}/courses', [StudentController::class, 'updateCourses'])
            ->name('students.courses.update');

        //Export student records
        Route::get('/students/export', [StudentController::class, 'export'])
            ->name('students.export');

        //Generate pdf report for the page
        Route::get('/students/report/pdf', [
            StudentReportController::class,
            'generate'
        ])->name('students.report.pdf');

        //Import student records to database
        Route::get('/students/import', [StudentController::class, 'showImport'])
            ->name('students.import.from');

        Route::post('/students/import', [StudentController::class, 'import'])
            ->name('students.import');
        
        Route::get('/students/trash', [StudentController::class, 'trash'])
            ->name('students.trash');

        Route::post('/students/{id}/restore', [StudentController::class, 'restore'])
            ->name('students.restore');

        Route::delete('/students/{id}/force-delete', [StudentController::class, 'forceDelete'])
            ->name('students.forceDelete');
    });
    
    
    //Logout users
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    
});
