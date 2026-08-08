<?php

use Illuminate\Support\Facades\Route;
use Modules\Files\Http\Controllers\AttachmentController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/attachments/{attachment}', [AttachmentController::class, 'show']);
    Route::delete('/attachments/{attachment}', [AttachmentController::class, 'destroy']);
});
