<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});
//students routes
//dispalys all students
Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
//route to display the form for creating student
Route::get('/students/create', [StudentsController::class, 'create'])->name('students.create');
//store a student in a student table
Route::post('/students', [StudentsController::class, 'store'])->name('students.store');
//find student detail by id
Route::get('/students/{student}', [StudentsController::class, 'show'])->name('students.show');
//Edit an existing student
Route::get('/students/{student}/edit', [StudentsController::class, 'edit'])->name('students.edit');
//update an existing student data
Route::put('/students/{student}', [StudentsController::class, 'update'])->name('students.update');
//delete student data
Route::delete('/students/{student}', [StudentsController::class, 'destroy'])->name('students.destroy');