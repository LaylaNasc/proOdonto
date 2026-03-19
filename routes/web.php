<?php

use App\Http\Controllers\ConvenioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DentistaController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dentista/dashboard', [DentistaController::class, 'index'])
        ->name('dentista.dashboard');
    Route::resource('pacientes', PacienteController::class)->except(['show', 'destroy']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('usuarios', UserController::class)->except(['show', 'destroy']);
    Route::patch('usuarios/{id}/ativar',   [UserController::class, 'ativar'])->name('usuarios.ativar');
    Route::patch('usuarios/{id}/inativar', [UserController::class, 'inativar'])->name('usuarios.inativar');

    Route::resource('convenios', ConvenioController::class)->except(['show', 'destroy']);
    Route::patch('convenios/{convenio}/ativar',   [ConvenioController::class, 'ativar'])->name('convenios.ativar');
    Route::patch('convenios/{convenio}/inativar', [ConvenioController::class, 'inativar'])->name('convenios.inativar');
});

require __DIR__.'/auth.php';
