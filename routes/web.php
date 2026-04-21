<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

// CRUD Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class);
