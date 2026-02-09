<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Channel\ChannelController;

Route::middleware('custom.auth')->group(function () {
    Route::get('/channels', [ChannelController::class, 'index']);
    Route::post('/channels', [ChannelController::class, 'store']);
    Route::put('/channels/{id}', [ChannelController::class, 'update']);
    Route::delete('/channels/{id}', [ChannelController::class, 'destroy']);
});
