<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\PostulacionController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/servicios', function () {
    return view('servicios');
})->name('servicios');

Route::get('/products', function () {
    return view('product');
})->name('product');

Route::get('/tyc', function () {
    return view('tyc');
})->name('tyc');

Route::get('/avisoprivacidad', function () {
    return view('avisopriv');
})->name('avisopriv');

Route::get('/cotizacion', [CotizacionController::class, 'create'])
    ->name('cotizacion.create');
Route::post('/cotizacion', [CotizacionController::class, 'store'])
    ->name('cotizacion.store');

Route::get('/trabaja-con-nosotros', [PostulacionController::class, 'create'])
    ->name('postulacion.create');
Route::post('/trabaja-con-nosotros', [PostulacionController::class, 'store'])
    ->name('postulacion.store');

Route::get('/productos', [ProductoController::class, 'catalogo'])
    ->name('productos.catalogo');
Route::get('/productos/{producto}', [ProductoController::class, 'showPublico'])
    ->name('productos.show');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', [UserController::class, 'index'])
        ->name('dashboard');
    Route::get('/perfil', [UserController::class, 'profile'])
        ->name('profile');
    Route::patch('/perfil', [UserController::class, 'updateProfile'])
        ->name('profile.update');
    Route::get('/mis-cotizaciones', [CotizacionController::class, 'misCotizaciones'])
        ->name('cotizaciones.mias');

    Route::middleware('auth.admin')->group(function () {

        Route::get('/admin', [AdminController::class, 'index'])
            ->name('admin.index');

        Route::prefix('admin')
            ->name('admin.')
            ->group(function () {

                // Cada grupo exige la sección correspondiente (ver User::PERMISOS).

                // Ventas + admin
                Route::middleware('seccion:productos')->group(function () {
                    Route::resource('productos', ProductoController::class)
                        ->except(['show']);
                });

                Route::middleware('seccion:cotizaciones')->group(function () {
                    Route::resource('cotizaciones', CotizacionController::class)
                        ->parameters(['cotizaciones' => 'cotizacion'])
                        ->only(['index', 'show', 'update', 'destroy']);

                    Route::get('cotizaciones/exportar/excel', [CotizacionController::class, 'exportExcel'])
                        ->name('cotizaciones.export.excel');
                    Route::get('cotizaciones/exportar/pdf', [CotizacionController::class, 'exportPdf'])
                        ->name('cotizaciones.export.pdf');
                });

                // RRHH + admin
                Route::middleware('seccion:postulaciones')->group(function () {
                    Route::resource('postulaciones', PostulacionController::class)
                        ->only(['index', 'show']);

                    Route::patch('postulaciones/{postulacion}/estado', [PostulacionController::class, 'updateEstado'])
                        ->name('postulaciones.estado');
                });

                Route::middleware('seccion:usuarios')->group(function () {
                    Route::get('/usuarios', [AdminController::class, 'usuarios'])
                        ->name('usuarios.index');
                    Route::delete('/usuarios/{user}', [AdminController::class, 'eliminarUsuario'])
                        ->name('usuarios.destroy');
                });

                // Solo admin: cambiar el rol (permisos) de una persona
                Route::patch('/usuarios/{user}/rol', [AdminController::class, 'cambiarRol'])
                    ->middleware('seccion:roles')
                    ->name('usuarios.rol');

                // Todos los trabajadores
                Route::get('/perfil', [AdminController::class, 'perfil'])
                    ->name('perfil');
                Route::patch('/perfil', [AdminController::class, 'actualizarPerfil'])
                    ->name('perfil.update');

            });
    });
});
