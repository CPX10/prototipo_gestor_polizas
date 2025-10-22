<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PolizaController;
use App\Http\Controllers\ReporteController;

// Redirigir la raíz al dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Rutas del Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Rutas de Clientes
Route::resource('clientes', ClienteController::class);

// Rutas de Pólizas
Route::resource('polizas', PolizaController::class);

// Rutas de Reportes
Route::prefix('reportes')->name('reportes.')->group(function () {
    Route::get('/', [ReporteController::class, 'index'])->name('index');
    Route::get('/general', [ReporteController::class, 'general'])->name('general');
    Route::get('/por-aseguradora', [ReporteController::class, 'porAseguradora'])->name('por-aseguradora');
    Route::get('/renovaciones', [ReporteController::class, 'renovaciones'])->name('renovaciones');
    Route::get('/cantidad-por-cliente', [ReporteController::class, 'cantidadPorCliente'])->name('cantidad-por-cliente');
    Route::get('/colectivos', [ReporteController::class, 'colectivos'])->name('colectivos');
    Route::get('/saldos', [ReporteController::class, 'saldos'])->name('saldos');
    
    // Rutas de exportación
    Route::post('/exportar-pdf', [ReporteController::class, 'exportarPdf'])->name('exportar-pdf');
    Route::post('/exportar-excel', [ReporteController::class, 'exportarExcel'])->name('exportar-excel');
});
