<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\AuthController;
use Modules\User\Http\Controllers\AdminController;
use Modules\User\Http\Controllers\DashboardController;

Route::middleware('throttle:6,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/resend-code', [AuthController::class, 'resendCode']);
    Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/admin/teachers', [AdminController::class, 'createTeacher']);
    Route::get('/dashboard/student/courses', [DashboardController::class, 'studentCourses']);
    Route::get('/dashboard/teacher/courses', [DashboardController::class, 'teacherCourses']);
    Route::get('/dashboard/teacher/students', [DashboardController::class, 'teacherStudents']);
});
