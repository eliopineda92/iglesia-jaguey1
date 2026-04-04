<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ReporteWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    
    // MOVIMIENTOS (Sistema Unificado)
    Route::get('/movimientos/reporte', [MovimientoController::class, 'reporte'])
        ->name('movimientos.reporte');
    Route::get('/movimientos/libro', [MovimientoController::class, 'libro'])
        ->name('movimientos.libro');
    Route::get('/movimientos/reportes/ingresos', [MovimientoController::class, 'reporteIngresos'])
        ->name('movimientos.reportes.ingresos');
    Route::get('/movimientos/reportes/egresos', [MovimientoController::class, 'reporteEgresos'])
        ->name('movimientos.reportes.egresos');
    Route::get('/movimientos/reportes/diezmos', [MovimientoController::class, 'reporteDiezmos'])
        ->name('movimientos.reportes.diezmos');
    Route::get('/movimientos/reportes/ofrendas', [MovimientoController::class, 'reporteOfrendas'])
        ->name('movimientos.reportes.ofrendas');
    
    // Resource para movimientos (index, create, store, show, edit, update, destroy)
    Route::resource('movimientos', MovimientoController::class);
    
    // REPORTES WEB (Imprimibles a PDF desde el navegador)
    Route::get('/reportes/web/libro-contable', [ReporteWebController::class, 'libroContableWeb'])
        ->name('reportes.web.libro-contable');
    Route::get('/reportes/web/estado-cuenta', [ReporteWebController::class, 'estadoCuentaWeb'])
        ->name('reportes.web.estado-cuenta');
    Route::get('/reportes/web/ingresos', [ReporteWebController::class, 'ingresosWeb'])
        ->name('reportes.web.ingresos');
    Route::get('/reportes/web/egresos', [ReporteWebController::class, 'egresosWeb'])
        ->name('reportes.web.egresos');
    Route::get('/reportes/web/diezmos', [ReporteWebController::class, 'diezmosWeb'])
        ->name('reportes.web.diezmos');
    Route::get('/reportes/web/ofrendas', [ReporteWebController::class, 'ofrendasWeb'])
        ->name('reportes.web.ofrendas');
    
    // PERFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
