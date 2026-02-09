<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Message\MessageController;
use App\Http\Controllers\Message\MessageUploadController;
use App\Http\Controllers\Message\MessageDownloadController;

Route::middleware('custom.auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::post('/messages/upload', [MessageUploadController::class, 'upload']);
    Route::get('/messages/{id}/download', [MessageDownloadController::class, 'download']);
    Route::put('/messages/{id}', [MessageController::class, 'update']);
    Route::delete('/messages/{id}', [MessageController::class, 'destroy']);
});
