<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InformeTecnicoController;
use App\Http\Controllers\OrdenServicioController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RepuestoController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resources([
        'clientes' => ClienteController::class,
        'tecnicos' => TecnicoController::class,
        'repuestos' => RepuestoController::class,
        'usuarios' => UserController::class,
    ]);

    Route::resource('ordenes', OrdenServicioController::class)->parameters(['ordenes' => 'ordene']);
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('informes', InformeTecnicoController::class)->only(['index', 'show']);
    Route::post('/ordenes/{orden}/informe', [InformeTecnicoController::class, 'store'])->name('ordenes.informe.store');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
});
