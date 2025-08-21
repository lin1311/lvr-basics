<?php

use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::resource('groups', GroupController::class);
Route::resource('groups.students', StudentController::class)->except(['index', 'edit', 'update', 'destroy']);