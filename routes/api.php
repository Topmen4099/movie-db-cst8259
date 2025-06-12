<?php

use App\Http\Controllers\GenreController;
use App\Http\Controllers\MovieController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::resource('genres', GenreController::class)->only(['index', 'show']);

Route::resource('movies', MovieController::class);
