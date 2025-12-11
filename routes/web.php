<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', [StudentController::class, 'index'])->name('students.web.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.web.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.web.store');
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.web.edit');
Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.web.update');
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.web.destroy');
