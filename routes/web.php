<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AjustesController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AlbaranController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AuthenticateOrAllowLocal;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware([AuthenticateOrAllowLocal::class])->group(function () {
    Route::get('/ajustes', [AjustesController::class, 'index'])->name('ajustes.index');
    Route::put('/ajustes', [AjustesController::class, 'update'])->name('ajustes.update');

    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/exportar', [ClienteController::class, 'export'])->name('clientes.export');
    Route::get('/clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
    Route::get('/clientes/{cliente}', [ClienteController::class, 'show'])->name('clientes.show');
    Route::get('/clientes/{cliente}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');

    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/exportar', [ProductoController::class, 'export'])->name('productos.export');
    Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
    Route::get('/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');

    Route::get('/albaranes', [AlbaranController::class, 'index'])->name('albaranes.index');
    Route::get('/albaranes/create', [AlbaranController::class, 'create'])->name('albaranes.create');
    Route::get('/albaranes/{albaran}', [AlbaranController::class, 'show'])->name('albaranes.show');
    Route::get('/albaranes/{albaran}/edit', [AlbaranController::class, 'edit'])->name('albaranes.edit');

    Route::get('/facturas', [FacturaController::class, 'index'])->name('facturas.index');
    Route::get('/facturas/create', [FacturaController::class, 'create'])->name('facturas.create');
    Route::get('/facturas/{factura}', [FacturaController::class, 'show'])->name('facturas.show');
});

// Rutas de modificación (sin caché)
Route::middleware([AuthenticateOrAllowLocal::class])->group(function () {
    // Clientes
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::post('/clientes/importar', [ClienteController::class, 'import'])->name('clientes.import');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

    // Productos
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::post('/productos/importar', [ProductoController::class, 'import'])->name('productos.import');
    Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

    // Albaranes
    Route::post('/albaranes', [AlbaranController::class, 'store'])->name('albaranes.store');
    Route::put('/albaranes/{albaran}', [AlbaranController::class, 'update'])->name('albaranes.update');
    Route::delete('/albaranes/{albaran}', [AlbaranController::class, 'destroy'])->name('albaranes.destroy');
    Route::get('/albaranes/{albaran}/pdf', [AlbaranController::class, 'generatePdf'])->name('albaranes.pdf');
    Route::get('/albaranes/{albaran}/ticket', [AlbaranController::class, 'generateTicket'])->name('albaranes.ticket');
    Route::patch('/albaranes/{albaran}/marcar-completado', [AlbaranController::class, 'marcarCompletado'])->name('albaranes.marcarCompletado');

    // Facturas
    Route::post('/facturas', [FacturaController::class, 'store'])->name('facturas.store');
    Route::put('/facturas/{factura}', [FacturaController::class, 'update'])->name('facturas.update');
    Route::delete('/facturas/{factura}', [FacturaController::class, 'destroy'])->name('facturas.destroy');
    Route::get('/facturas/{factura}/pdf', [FacturaController::class, 'generatePdf'])->name('facturas.pdf');
    Route::patch('/facturas/{factura}/marcar-pagada', [FacturaController::class, 'marcarPagada'])->name('facturas.marcarPagada');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/informes', [InformeController::class, 'index'])->name('dashboard.informes');
    Route::get('/dashboard/informes/ventas', [InformeController::class, 'ventas'])->name('dashboard.informes.ventas');
});

// Rutas de perfil
require __DIR__.'/profile.php';

// Incluir rutas de autenticación si no están ya definidas por Fortify/Breeze
// require __DIR__.'/auth.php'; // Asegúrate de que auth.php exista si lo necesitas
