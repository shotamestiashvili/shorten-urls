<?php

use Illuminate\Support\Facades\Route;


Route::post('/create', [\App\Http\Controllers\UrlController::class, 'create']);;
Route::get('/{shorten}', [\App\Http\Controllers\UrlController::class, 'show']);
