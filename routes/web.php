<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response('To-Do REST API')
    ->header('Content-Type', 'text/plain')
);
