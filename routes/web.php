<?php

use App\Livewire\GestionColaboradores;
use App\Livewire\IncapacityRequestForm;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ============================================
// RUTAS PÚBLICAS (VISITANTES)
// ============================================
Route::middleware(['auth', 'verified', 'role:visitante|colaborador|administrador'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Ver incapacidades (TODOS pueden leer)
    Route::livewire('/incapacidades', 'pages::incapacities.index')
        ->name('incapacity-requests.index');
});

// ============================================
// RUTAS PARA COLABORADORES Y ADMINISTRADORES
// ============================================
Route::middleware(['auth', 'verified', 'role:colaborador|administrador'])->group(function () {

    // Crear incapacidad
    Route::get('/incapacidades/nueva', IncapacityRequestForm::class)
        ->name('incapacity-requests.create');

    // Editar incapacidad
    Route::get('/incapacidades/{incapacityRequest}/editar', IncapacityRequestForm::class)
        ->name('incapacity-requests.edit');
});

// ============================================
// RUTAS SOLO PARA ADMINISTRADORES
// ============================================
Route::middleware(['auth', 'verified', 'role:administrador'])->group(function () {

    // Gestión de colaboradores
    Route::get('/colaboradores', GestionColaboradores::class)
        ->name('colaboradores.index');

    // Aprobar/Rechazar incapacidades
    Route::get('/aprobaciones', \App\Livewire\AprobacionIncapacidades::class)
        ->name('aprobaciones');

    // Reportes
    Route::get('/reportes', \App\Livewire\Reportes::class)
        ->name('reportes');
});

require __DIR__.'/settings.php';
