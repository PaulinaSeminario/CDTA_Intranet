<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\WPController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\UnidadController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\StockCriticoController;
use App\Http\Controllers\ProductoTerminadoController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ReporteController;


// LOGIN
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// LOGOUT
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// RUTAS PROTEGIDAS POR LOGIN
Route::middleware(['auth'])->group(function () {

    // DASHBOARDS POR ROL
    Route::get('/admin/dashboard', fn() => view('dashboards.admin'))->name('admin.dashboard');
    Route::get('/gestor/dashboard', fn() => view('dashboards.editorwp'))->name('gestor.dashboard');
    Route::get('/editor/dashboard', fn() => view('dashboards.gestorbd'))->name('editor.dashboard');

   Route::get('/inicio', function() {return view('dashboards.gestor');})->name('inicio');

    // NOTICIAS -> REDIRECCIÓN A WORDPRESS
    Route::get('/noticias/nuevo', [WPController::class, 'nuevaNoticia'])->name('noticias.nueva');
    Route::get('/noticias/editar', [WPController::class, 'editarNoticias'])->name('noticias.editar');
    Route::get('/noticias/ver', [WPController::class, 'verNoticias'])->name('noticias.ver');


    Route::get('/categorias', [App\Http\Controllers\CategoriaController::class, 'index'])->name('categorias.index');
    Route::resource('categorias', CategoriaController::class);
    Route::resource('unidades', UnidadController::class);

    // INSUMOS
Route::resource('insumos', InsumoController::class);
Route::get('/stock-critico', [StockCriticoController::class, 'index'])->name('stock.critico');
Route::post('/stock-critico/entrada/{id}', [StockCriticoController::class, 'registrarEntrada'])->name('stock.critico.entrada');


// PRODUCCIÓN
Route::resource('productos', ProductoTerminadoController::class);
/* === RECETAS === */

Route::get('/recetas', [RecetaController::class, 'index'])->name('recetas.index');
Route::get('/recetas/{id}/edit', [RecetaController::class, 'edit'])->name('recetas.edit');
Route::get('/recetas/crear/{producto_id}', [RecetaController::class, 'createFromProduct'])->name('recetas.create.fromProduct');


Route::post('/recetas/{id}/add', [RecetaController::class, 'addIngredient'])->name('recetas.addIngredient');
Route::put('/receta-detalle/{detalle_id}', [RecetaController::class, 'updateIngredient'])->name('recetas.updateIngredient');
Route::delete('/receta-detalle/{detalle_id}', [RecetaController::class, 'deleteIngredient'])->name('recetas.deleteIngredient');

// Registrar movimiento
Route::get('/movimientos/registrar', [MovimientoController::class, 'create'])->name('movimientos.registrar');

// Guardar movimiento
Route::post('/movimientos', [MovimientoController::class, 'store'])->name('movimientos.store');

// Historial de movimientos
Route::get('/movimientos/historial', [MovimientoController::class, 'historial'])->name('movimientos.historial');

// REPORTES
Route::get('/reporte/stock', [ReporteController::class, 'stock'])->name('reporte.stock');
Route::get('/reporte/consumo', [ReporteController::class, 'consumo'])->name('reporte.consumo');

});
