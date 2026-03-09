<?php

use App\Http\Controllers\Api\UrlController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::prefix('urls')->group(function(){
    Route::get('/', [UrlController::class, 'index']);
    Route::post('/', [UrlController::class, 'store']);
    Route::delete('/{id}', [UrlController::class, 'destroy']);
});
