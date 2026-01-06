<?php

use App\Http\Controllers\student\AuthStudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\teacher\AuthTeacherController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('home');
});

Route::get('/kelas', function () {
    return view('kelas');
});


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/dashboard',[AuthStudentController::class, 'index'])->name('student.dashboard');


});

Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/teacher/dashboard',[AuthTeacherController::class, 'index'])->name('teacher.dashboard');


});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
