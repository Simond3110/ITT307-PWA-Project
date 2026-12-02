<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/offline', function () { return view('offline'); })->name('offline');
Route::get('/dashboard', function () {
    return redirect()->route('admin.courses.index');
})->middleware(['auth'])->name('dashboard');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
Route::get('/admissions', function () {
    return view('admissions');
})->name('admissions');
Route::get('/social', function () {
    return view('social');
})->name('social');
Route::get('/contact', [MessageController::class, 'create'])->name('contact');
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');

Route::middleware(['auth'])->group(function () {
    Route::get('admin/courses', [CourseController::class, 'adminIndex'])->name('admin.courses.index');
    Route::get('admin/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
    Route::post('admin/courses', [CourseController::class, 'store'])->name('admin.courses.store');
    Route::get('admin/courses/{course}/edit', [CourseController::class, 'edit'])->name('admin.courses.edit');
    Route::put('admin/courses/{course}', [CourseController::class, 'update'])->name('admin.courses.update');
    Route::delete('admin/courses/{course}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');

    Route::get('admin/staff', [StaffController::class, 'adminIndex'])->name('admin.staff.index');
    Route::get('admin/staff/create', [StaffController::class, 'create'])->name('admin.staff.create');
    Route::post('admin/staff', [StaffController::class, 'store'])->name('admin.staff.store');
    Route::get('admin/staff/{staff}/edit', [StaffController::class, 'edit'])->name('admin.staff.edit');
    Route::put('admin/staff/{staff}', [StaffController::class, 'update'])->name('admin.staff.update');
    Route::delete('admin/staff/{staff}', [StaffController::class, 'destroy'])->name('admin.staff.destroy');

    Route::get('admin/messages', [MessageController::class, 'adminIndex'])->name('admin.messages');
});

Route::get('/api/courses', function () {
    return \App\Models\Course::all();
});

require __DIR__.'/auth.php';