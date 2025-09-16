<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

// API Routes
Route::post('/api/save-data', [DataController::class, 'store']);
Route::get('/fetch-data', [DataController::class, 'fetchData']);
Route::put('/api/update-data/{id}', [DataController::class, 'update']);
Route::delete('/api/delete-data/{id}', [DataController::class, 'destroy']);
