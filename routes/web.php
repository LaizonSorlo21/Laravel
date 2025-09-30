<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ParentController;

// Rutas públicas
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/historia', [HomeController::class, 'historia'])->name('home.historia');
Route::get('/noticias', [HomeController::class, 'noticias'])->name('home.noticias');
Route::get('/ubicacion', [HomeController::class, 'ubicacion'])->name('home.ubicacion');
Route::get('/matricula', [HomeController::class, 'matricula'])->name('home.matricula');
Route::post('/matricula', [HomeController::class, 'storeMatricula'])->name('home.matricula.store');

// Rutas de Administrador
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/teachers', [AdminController::class, 'storeTeacher'])->name('admin.teachers.store');
    Route::post('/attendance', [AdminController::class, 'storeAttendance'])->name('admin.attendance.store');
});

// Rutas de Docente
Route::prefix('teacher')->group(function () {
    Route::get('/', [TeacherController::class, 'index'])->name('teacher.index');
    Route::post('/students', [TeacherController::class, 'storeStudent'])->name('teacher.students.store');
    Route::post('/materials', [TeacherController::class, 'storeMaterial'])->name('teacher.materials.store');
});

// Rutas de Alumno
Route::prefix('student')->group(function () {
    Route::get('/', [StudentController::class, 'index'])->name('student.index');
    Route::get('/attendance', [StudentController::class, 'attendance'])->name('student.attendance');
    Route::get('/materials', [StudentController::class, 'materials'])->name('student.materials');
});

// Rutas de Padre de Familia
Route::prefix('parent')->group(function () {
    Route::get('/', [ParentController::class, 'index'])->name('parent.index');
    Route::get('/child-attendance', [ParentController::class, 'childAttendance'])->name('parent.child.attendance');
    Route::get('/child-tasks', [ParentController::class, 'childTasks'])->name('parent.child.tasks');
});