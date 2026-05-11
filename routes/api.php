<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ApiController;

Route::post('/login', [ApiController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/tasks', [ApiController::class, 'tasks']);
    Route::post('/submit', [ApiController::class, 'submit']);
    Route::get('/grades', [ApiController::class, 'grades']);
});
