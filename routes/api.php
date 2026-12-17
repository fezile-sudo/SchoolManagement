<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SchoolClassController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/{student}', [StudentController::class, 'show']);
Route::post('/students', [StudentController::class, 'store']);
Route::put('/students/{student}', [StudentController::class, 'update']);
Route::delete('/students/{student}', [StudentController::class, 'destroy']);
Route::get('/students/email/{studentByEmail}', [StudentController::class, 'showByEmail']);

Route::get('/school-classes', [SchoolClassController::class, 'index']);
Route::get('/school-classes/{id}', [SchoolClassController::class, 'show']);
Route::post('/school-classes', [SchoolClassController::class, 'store']);
Route::put('/school-classes/{id}', [SchoolClassController::class, 'update']);
Route::delete('/school-classes/{id}', [SchoolClassController::class, 'destroy']);

Route::get('/school-classes/{schoolClass}/students', [StudentController::class, 'classStudents']);