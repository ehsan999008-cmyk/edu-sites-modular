<?php

use Illuminate\Support\Facades\Route;
use Modules\Course\Http\Controllers\CourseController;
use Modules\Course\Http\Controllers\ChapterController;
use Modules\Course\Http\Controllers\CourseSessionController;
use Modules\Course\Http\Controllers\EnrollmentController;

Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{course}', [CourseController::class, 'show']);
Route::get('/courses/{course}/tree', [CourseController::class, 'tree']);
Route::get('/courses/{course}/chapters', [ChapterController::class, 'index']);
Route::get('/chapters/{chapter}', [ChapterController::class, 'show']);
Route::get('/chapters/{chapter}/sessions', [CourseSessionController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/courses', [CourseController::class, 'store']);
    Route::put('/courses/{course}', [CourseController::class, 'update']);
    Route::delete('/courses/{course}', [CourseController::class, 'destroy']);
    Route::post('/courses/{course}/chapters', [ChapterController::class, 'store']);
    Route::put('/chapters/{chapter}', [ChapterController::class, 'update']);
    Route::delete('/chapters/{chapter}', [ChapterController::class, 'destroy']);
    Route::get('/sessions/{courseSession}', [CourseSessionController::class, 'show']);
    Route::post('/chapters/{chapter}/sessions', [CourseSessionController::class, 'store']);
    Route::put('/sessions/{courseSession}', [CourseSessionController::class, 'update']);
    Route::delete('/sessions/{courseSession}', [CourseSessionController::class, 'destroy']);
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'enroll']);
    Route::post('/courses/{course}/grant-access', [EnrollmentController::class, 'grantAccess']);
});
