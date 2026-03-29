<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IngresoController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\OfrendaController;
use App\Http\Controllers\DiezmoController;
use App\Http\Controllers\ReporteMensualController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ingresos
    Route::resource('ingresos', IngresoController::class);

    // Gastos
    Route::resource('gastos', GastoController::class);

    // Ofrendas
    Route::resource('ofrendas', OfrendaController::class);

    // Diezmos
    Route::resource('diezmos', DiezmoController::class);

    // Reportes
    Route::get('/reportes', [ReporteMensualController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/print', [ReporteMensualController::class, 'print'])->name('reportes.print');
    Route::get('/reportes/print-ingresos', [ReporteMensualController::class, 'printIngresos'])->name('reportes.printIngresos');
    Route::get('/reportes/print-gastos', [ReporteMensualController::class, 'printGastos'])->name('reportes.printGastos');
    Route::get('/reportes/print-ofrendas', [ReporteMensualController::class, 'printOfrendas'])->name('reportes.printOfrendas');
    Route::get('/reportes/print-diezmos', [ReporteMensualController::class, 'printDiezmos'])->name('reportes.printDiezmos');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
	
});

require __DIR__.'/auth.php';
