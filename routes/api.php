<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::middleware('api')->group(fn () =>
    Route::apiResource('tasks', TaskController::class)
);
