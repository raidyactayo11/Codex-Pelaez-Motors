<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ClientePanelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InformeTecnicoController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\OrdenServicioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RepuestoController;
use App\Http\Controllers\TecnicoDashboardController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil/password', [ProfileController::class, 'updatePassword'])->name('perfil.password.update');

    Route::resources([
        'clientes' => ClienteController::class,
        'vehiculos' => VehiculoController::class,
        'tecnicos' => TecnicoController::class,
        'repuestos' => RepuestoController::class,
        'insumos' => InsumoController::class,
        'usuarios' => UserController::class,
    ]);

    Route::resource('ordenes', OrdenServicioController::class)->parameters(['ordenes' => 'ordene']);
    Route::get('/ordenes-archivadas', [OrdenServicioController::class, 'archivadas'])->name('ordenes.archivadas');
    Route::put('/ordenes/{orden}/archivar', [OrdenServicioController::class, 'archivar'])->name('ordenes.archivar');
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/ventas/{venta}/imprimir', [VentaController::class, 'imprimir'])->name('ventas.imprimir');
    Route::resource('informes', InformeTecnicoController::class)->only(['index', 'show']);
    Route::get('/informes/{informe}/imprimir', [InformeTecnicoController::class, 'imprimir'])->name('informes.imprimir');
    Route::post('/ordenes/{orden}/informe', [InformeTecnicoController::class, 'store'])->name('ordenes.informe.store');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/excel', [ReporteController::class, 'exportarExcel'])->name('reportes.excel');
    Route::get('/reportes/pdf', [ReporteController::class, 'exportarPdf'])->name('reportes.pdf');
    Route::put('/usuarios/{usuario}/password', [UserController::class, 'resetPassword'])->name('usuarios.password.reset');

    Route::prefix('tecnico')->name('tecnico.')->group(function () {
        Route::get('/dashboard', [TecnicoDashboardController::class, 'index'])->name('dashboard');
        Route::get('/servicios', [TecnicoDashboardController::class, 'servicios'])->name('servicios.index');
        Route::get('/servicios/{orden}', [TecnicoDashboardController::class, 'show'])->name('servicios.show');
        Route::put('/servicios/{orden}/iniciar', [TecnicoDashboardController::class, 'iniciar'])->name('servicios.iniciar');
        Route::put('/servicios/{orden}', [TecnicoDashboardController::class, 'update'])->name('servicios.update');
        Route::put('/servicios/{orden}/finalizar', [TecnicoDashboardController::class, 'finalizar'])->name('servicios.finalizar');
    });

    Route::prefix('cliente')->name('cliente.')->group(function () {
        Route::get('/dashboard', [ClientePanelController::class, 'dashboard'])->name('dashboard');
    });
});
