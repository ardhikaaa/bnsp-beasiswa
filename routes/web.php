<?php

use App\Http\Controllers\BeasiswaControllers;
use App\Http\Controllers\DaftarControllers;
use Illuminate\Support\Facades\Route;

Route::get('/', [BeasiswaControllers::class, 'index']);

Route::resource('beasiswa', BeasiswaControllers::class);
Route::resource('daftar', DaftarControllers::class);