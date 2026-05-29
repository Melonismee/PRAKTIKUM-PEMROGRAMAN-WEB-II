<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', [ProfileController::class, 'index'])->name('beranda');
Route::get('/profil', [ProfileController::class, 'profil'])->name('profil');
Route::get('/pengalaman/{id}', [ProfileController::class, 'detail'])->name('pengalaman.detail');
