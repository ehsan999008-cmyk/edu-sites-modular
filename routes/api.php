<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\CourseSessionController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

$authThrottle = 'throttle:' . config('edu.auth.throttle_max_attempts') . ',' . config('edu.auth.throttle_decay_minutes');

Route::middleware($authThrottle)->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/resend-code', [AuthController::class, 'resendCode']);
    Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{course}', [CourseController::class, 'show']);
Route::get('/courses/{course}/tree', [CourseController::class, 'tree']);
Route::get('/courses/{course}/chapters', [ChapterController::class, 'index']);
Route::get('/chapters/{chapter}', [ChapterController::class, 'show']);
Route::get('/chapters/{chapter}/sessions', [CourseSessionController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/courses', [CourseController::class, 'store']);
    Route::put('/courses/{course}', [CourseController::class, 'update']);
    Route::delete('/courses/{course}', [CourseController::class, 'destroy']);

    Route::get('/courses/{course}/full', [CourseController::class, 'fullTree']);

    Route::post('/courses/{course}/chapters', [ChapterController::class, 'store']);
    Route::put('/chapters/{chapter}', [ChapterController::class, 'update']);
    Route::delete('/chapters/{chapter}', [ChapterController::class, 'destroy']);
    Route::get('/sessions/{courseSession}', [CourseSessionController::class, 'show']);
    Route::post('/chapters/{chapter}/sessions', [CourseSessionController::class, 'store']);
    Route::put('/sessions/{courseSession}', [CourseSessionController::class, 'update']);
    Route::delete('/sessions/{courseSession}', [CourseSessionController::class, 'destroy']);
    Route::get('/attachments/{attachment}', [AttachmentController::class, 'show']);
    Route::delete('/attachments/{attachment}', [AttachmentController::class, 'destroy']);
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'enroll']);

    Route::middleware('student')->group(function () {
        Route::get('/dashboard/student/courses', [DashboardController::class, 'studentCourses']);
    });

    Route::middleware('teacher')->group(function () {
        Route::get('/dashboard/teacher/courses', [DashboardController::class, 'teacherCourses']);
        Route::get('/dashboard/teacher/students', [DashboardController::class, 'teacherStudents']);
        Route::post('/courses/{course}/grant-access', [EnrollmentController::class, 'grantAccess']);
    });

    Route::middleware('admin')->group(function () {
        Route::post('/admin/teachers', [AdminController::class, 'createTeacher']);
    });

});
