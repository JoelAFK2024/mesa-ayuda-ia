<?php

use App\Http\Controllers\AdminUsuarioController;
use App\Http\Controllers\IncidenciaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('incidencias.index')
        : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('incidencias.index'))->name('dashboard');

    Route::get('/incidencias', [IncidenciaController::class, 'index'])->name('incidencias.index');
    Route::get('/incidencias/nueva', [IncidenciaController::class, 'create'])->name('incidencias.create');
    Route::post('/incidencias', [IncidenciaController::class, 'store'])->name('incidencias.store');
    Route::get('/incidencias/{incidencia}', [IncidenciaController::class, 'show'])->name('incidencias.show');

    Route::patch('/incidencias/{incidencia}/reasignar', [IncidenciaController::class, 'reasignar'])
        ->middleware('role:agente,admin')
        ->name('incidencias.reasignar');

    Route::patch('/incidencias/{incidencia}/estado', [IncidenciaController::class, 'cambiarEstado'])
        ->middleware('role:tecnico,agente,admin')
        ->name('incidencias.estado');

    Route::get('/reportes', [ReporteController::class, 'index'])
        ->middleware('role:agente,admin')
        ->name('reportes.index');

    Route::get('/admin/usuarios', [AdminUsuarioController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.usuarios');
    Route::post('/admin/usuarios', [AdminUsuarioController::class, 'store'])
        ->middleware('role:admin')
        ->name('admin.usuarios.store');
    Route::patch('/admin/usuarios/{user}', [AdminUsuarioController::class, 'updateRole'])
        ->middleware('role:admin')
        ->name('admin.usuarios.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
