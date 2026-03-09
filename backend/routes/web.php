<?php

use App\Http\Controllers\Api\UrlController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/{slug}', [UrlController::class, 'redirect'])
    ->where('slug', '[A-Za-z0-9_\-]+');
