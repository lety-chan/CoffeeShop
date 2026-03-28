<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MetodoController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EdadController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\OrdenController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\TamanoController;
use App\Http\Controllers\ExtrasController;
use App\Http\Controllers\OcupacionController;
use App\Http\Controllers\CategoriaExtrasController;
use App\Http\Controllers\DbUpController;
use App\Http\Controllers\CanalController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/prueba', function () {
    return probar_helper();
});

Route::group(['middleware' => ['auth', AdminMiddleware::class]], function () {
    

    //catalogo para Categoria
    Route::get('/categoria', [CategoriaController::class, 'index'])->name('categoria.listado');
    Route::get('/categoria/datos', [CategoriaController::class, 'datos'])->name('categorias.datos');
    Route::get('/categoria/formulario/{id?}', [CategoriaController::class, 'formulario'])->name('categoria.formulario');
    //CRUD
    Route::post('/categoria/save', [CategoriaController::class, 'save'])->name('categoria.save');

    //catalogo para Categoriaextras
    Route::get('/categoriaextras', [CategoriaExtrasController::class, 'index'])->name('categoriaextras.listado');
    Route::get('/categoriaextras/datos', [CategoriaExtrasController::class, 'datos'])->name('categoria.datos');
    Route::get('/categoriaextras/formulario/{id?}', [CategoriaExtrasController::class, 'formulario'])->name('categoriaextras.formulario');
    //CRUD
    Route::post('/categoriaextras/save', [CategoriaExtrasController::class, 'save'])->name('categoriaextras.save');

    //catalogo para Extras
    Route::get('/extras', [ExtrasController::class, 'index'])->name('extras.listado');
    Route::get('/extras/datos', [ExtrasController::class, 'datos'])->name('extras.datos');
    Route::get('/extras/formulario/{id?}', [ExtrasController::class, 'formulario'])->name('extras.formulario');
    //CRUD
    Route::post('/extras/save', [ExtrasController::class, 'save'])->name('extras.save');

    //catalogo para Productos
    Route::get('/productos', [ProductosController::class, 'index'])->name('producto.listado');
    Route::get('/productos/datos', [ProductosController::class, 'datos'])->name('productos.datos');
    Route::get('/productos/formulario/{id?}', [ProductosController::class, 'formulario'])->name('producto.formulario');
    //CRUD
    Route::post('/productos/save', [ProductosController::class, 'save'])->name('producto.save');

    //catalogo para Metodo
    Route::get('/metodo', [MetodoController::class, 'index'])->name('metodo.listado');
    Route::get('/metodo/formulario/{id?}', [MetodoController::class, 'formulario'])->name('metodo.formulario');
    //CRUD
    Route::post('/metodo/save', [MetodoController::class, 'save'])->name('metodo.save');

    //catalogo para canal  
    Route::get('/canal', [CanalController::class, 'index'])->name('canal.listado');
    Route::get('/canal/formulario/{id?}', [CanalController::class, 'formulario'])->name('canal.formulario');
    //CRUD
    Route::post('/canal/save', [CanalController::class, 'save'])->name('canal.save');

    //catalogo para Edad
    Route::get('/edad', [EdadController::class, 'index'])->name('edad.listado');
    Route::get('/edad/formulario/{id?}', [EdadController::class, 'formulario'])->name('edad.formulario');
    //CRUD
    Route::post('/edad/save', [EdadController::class, 'save'])->name('edad.save');
    

    //catalogo para Ocupacion
    Route::get('/ocupacion', [OcupacionController::class, 'index'])->name('ocupacion.listado');
    Route::get('/ocupacion/formulario/{id?}', [OcupacionController::class, 'formulario'])->name('ocupacion.formulario');
    //CRUD
    Route::post('/ocupacion/save', [OcupacionController::class, 'save'])->name('ocupacion.save');
    
    //catalogo para Tamaño
    Route::get('/tamanos', [TamanoController::class, 'index'])->name('tamano.listado');
    Route::get('/tamanos/datos', [TamanoController::class, 'datos'])->name('tamano.datos');
    Route::get('/tamanos/formulario/{id?}', [TamanoController::class, 'formulario'])->name('tamano.formulario');
    //CRUD
    Route::post('/tamano/save', [TamanoController::class, 'save'])->name('tamano.save');

    //catalogo para Rol
    Route::get('/rol', [RolController::class, 'index'])->name('rol.listado');
    Route::get('/rol/datos', [RolController::class, 'datos'])->name('rol.datos');
    Route::get('/rol/formulario/{id?}', [RolController::class, 'formulario'])->name('rol.formulario');
    //CRUD
    Route::post('/rol/save', [RolController::class, 'save'])->name('rol.save');

   

});

//KPI
  Route::get('/dashboard', [DashboardController::class, 'index']) ->name('dashboard');
    Route::match(['GET', 'POST'],'/dashboard/ventas', [DashboardController::class, 'total_ventas']) ->name('ventas');
    Route::match(['GET', 'POST'],'/dashboard/ventas/categoria', [DashboardController::class, 'ventas_categoria']) ->name('categorias');
    Route::match(['GET', 'POST'],'/dashboard/ventas/productos', [DashboardController::class, 'ventas_producto']) ->name('ventasproductos');
    Route::match(['GET', 'POST'],'/dashboard/demografico/genero', [DashboardController::class, 'demografico_genero']) ->name('demografico.genero');
    Route::match(['GET', 'POST'],'/dashboard/demografico/edades', [DashboardController::class, 'demografico_edades']) ->name('demografico.edades');



//orden
    Route::get('/usuario/profile/productos', [OrdenController::class, 'productos'])->name('productos');
    Route::get('/usuario/profile', [OrdenController::class, 'categoria'])->name('profile');  
    Route::get('/usuario/profile/tamanos', [OrdenController::class, 'tamanos'])->name('tamanos');

    
//ruta usuarios
Route::get('/usuario', [UsuarioController::class, 'index']) ->name('usuario.listado');
Route::get('/usuario/formulario/{id?}', [UsuarioController::class, 'formulario'])->name('usuario.formulario');
//insertar, modifica y elimina usuarios
Route::post('/usuario/save/', [UsuarioController::class, 'save'])->name('usuario.save');

//Datos ficticios
Route::get('/dbup/clientes', [DbUpController::class, 'clientes']) ->name('clientesfake');
Route::get('/dbup/ordenes', [DbUpController::class, 'ordenes']) ->name('ordenesfake');

//autoregistro
Route::get('/signup', [UsuarioController::class, 'autoregistro']) ->name('signup');
Route::post('/signup/save', [UsuarioController::class, 'saveautoregistro']) ->name('autoregistro.save');

//login y logout
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login/iniciar', [LoginController::class, 'iniciar_sesion']) ->name('iniciarsesion');
Route::post('/login/iniciar/admin', [LoginController::class, 'iniciar']) ->name('iniciar');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');



