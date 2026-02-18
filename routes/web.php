<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Student management routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('students', StudentController::class);
});

// Attendance management routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('attendance/mark', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('attendance/mark', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('attendance/{date}', [AttendanceController::class, 'show'])->name('attendance.show');
    Route::get('attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
});

require __DIR__.'/settings.php';
