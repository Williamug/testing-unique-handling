<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\Tenant;

// Welcome/Home Route
Route::get('/', [UserController::class, 'create'])->name('home');

// User Resource Routes
Route::resource('users', UserController::class)->except(['create']);
