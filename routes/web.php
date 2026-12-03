<?php

use App\Http\Controllers\ProblemController;
use App\Http\Controllers\SolutionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routes for Problems
Route::resource('problems', ProblemController::class);

// Routes for Solutions
Route::resource('solutions', SolutionController::class);