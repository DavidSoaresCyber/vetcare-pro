<?php

use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\DoencaController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::resource('tutors', TutorController::class)->except('show');
Route::resource('pets', PetController::class)->except('show');
Route::resource('veterinarios', VeterinarioController::class)->except('show');
Route::resource('doencas', DoencaController::class)->except('show');
Route::resource('consultas', ConsultaController::class)->except('show');
