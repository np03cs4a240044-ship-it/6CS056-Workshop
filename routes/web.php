<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Course Search
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Student Search
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Course CRUD
    Route::resource('courses', CourseController::class);

    // Student CRUD
    Route::resource('students', StudentController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});