<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\RedController;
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

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//admin routs
Route::get('/home', [App\Http\Controllers\AdminController::class, 'index'])->name('home.index')->middleware('auth');

//rutas para el admin
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');

//rutas para el admin-admin
Route::get('/admin/usuarios', [App\Http\Controllers\UsuarioController::class, 'index'])->name('admin.usuarios.index')->middleware('auth');
//crear usuarios
Route::get('/admin/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'create'])->name('admin.usuarios.create')->middleware('auth');
//por el metoido post se enviara la informacion al conrolador a la funcion store y esta va recuperar los datos por json
Route::post('/admin/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'store'])->name('admin.usuarios.store')->middleware('auth');
//Accion Show obtener la informacion pasaremos id 
Route::get('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'show'])->name('admin.usuarios.show')->middleware('auth');
//actualizar
//visualizar datos
Route::get('/admin/usuarios/{id}/edit', [App\Http\Controllers\UsuarioController::class, 'edit'])->name('admin.usuarios.edit')->middleware('auth');
//procesar datos
Route::put('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'update'])->name('admin.usuarios.update')->middleware('auth');
//Delete visualiar dato antes de eliminar
Route::get('/admin/usuarios/{id}/confirm-delete', [App\Http\Controllers\UsuarioController::class, 'confirmDelete'])->name('admin.usuarios.confirmDelete')->middleware('auth');
Route::delete('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy')->middleware('auth');

///////////////////Rutas para el admin roles/////////////////////
Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index')->middleware('auth');
Route::get('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'create'])->name('admin.roles.create')->middleware('auth');
Route::post('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store')->middleware('auth');
Route::get('/admin/roles/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('admin.roles.edit')->middleware('auth');
Route::put('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update')->middleware('auth');
Route::put('/admin/roles/permisos/{id}', [App\Http\Controllers\RoleController::class, 'permisos'])->name('admin.roles.permisos')->middleware('auth');
Route::delete('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware('auth');

///////////////////Rutas para el admin Empleado/////////////////////
Route::get('/admin/empleados', [App\Http\Controllers\EmpleadoController::class, 'index'])->name('admin.empleados.index')->middleware('auth');
Route::get('/admin/empleados/create', [App\Http\Controllers\EmpleadoController::class, 'create'])->name('admin.empleados.create')->middleware('auth');
Route::post('/admin/empleados/create', [App\Http\Controllers\EmpleadoController::class, 'store'])->name('admin.empleados.store')->middleware('auth');
Route::get('/admin/empleados/show/{id}', [App\Http\Controllers\EmpleadoController::class, 'show'])->name('admin.empleados.show')->middleware('auth');
Route::get('/admin/empleados/{id}/edit', [App\Http\Controllers\EmpleadoController::class, 'edit'])->name('admin.empleados.edit')->middleware('auth');
Route::put('/admin/empleados/{id}', [App\Http\Controllers\EmpleadoController::class, 'update'])->name('admin.empleados.update')->middleware('auth');
Route::delete('/admin/empleados/{id}', [App\Http\Controllers\EmpleadoController::class, 'destroy'])->name('admin.empleados.destroy')->middleware('auth');

///////////////////Rutas para el admin Dptos/////////////////////
Route::get('/admin/departamentos', [App\Http\Controllers\DepartamentoController::class, 'index'])->name('admin.departamentos.index')->middleware('auth');
Route::get('/admin/departamentos/create', [App\Http\Controllers\DepartamentoController::class, 'create'])->name('admin.departamentos.create')->middleware('auth');
Route::post('/admin/departamentos/create', [App\Http\Controllers\DepartamentoController::class, 'store'])->name('admin.departamentos.store')->middleware('auth');
Route::get('/admin/departamentos/{id}/edit', [App\Http\Controllers\DepartamentoController::class, 'edit'])->name('admin.departamentos.edit')->middleware('auth');
Route::put('/admin/departamentos/{id}', [App\Http\Controllers\DepartamentoController::class, 'update'])->name('admin.departamentos.update')->middleware('auth');
Route::get('/admin/departamentos/{id}/confirm-delete', [App\Http\Controllers\DepartamentoController::class, 'confirmDelete'])->name('admin.departamentos.confirmDelete')->middleware('auth');
Route::delete('/admin/departamentos/{id}', [App\Http\Controllers\DepartamentoController::class, 'destroy'])->name('admin.departamentos.destroy')->middleware('auth');

///////////////////Rutas para el admin Equipos/////////////////////
Route::get('/admin/equipos', [App\Http\Controllers\EquipoController::class, 'index'])->name('admin.equipos.index')->middleware('auth');
Route::get('/admin/equipos/create', [App\Http\Controllers\EquipoController::class, 'create'])->name('admin.equipos.create')->middleware('auth');
Route::post('/admin/equipos/create', [App\Http\Controllers\EquipoController::class, 'store'])->name('admin.equipos.store')->middleware('auth');

Route::get('/admin/equipos/show/{id}', [App\Http\Controllers\EquipoController::class, 'show'])->name('admin.equipos.show')->middleware('auth');
Route::get('/admin/equipos/{id}/edit', [App\Http\Controllers\EquipoController::class, 'edit'])->name('admin.equipos.edit')->middleware('auth');
Route::put('/admin/equipos/{id}', [App\Http\Controllers\EquipoController::class, 'update'])->name('admin.equipos.update')->middleware('auth');
Route::delete('/admin/equipos/{id}', [App\Http\Controllers\EquipoController::class, 'destroy'])->name('admin.equipos.destroy')->middleware('auth');
Route::get('/admin/equipos/reportes', [App\Http\Controllers\EquipoController::class, 'reportes'])->name('admin.equipos.reportes')->middleware('auth');
Route::get('/admin/equipos/pdf', [App\Http\Controllers\EquipoController::class, 'pdf'])->name('admin.equipos.pdf')->middleware('auth');
Route::get('/admin/equipos/redes', [App\Http\Controllers\EquipoController::class, 'redes'])->name('admin.equipos.redes')->middleware('auth');
Route::get('/admin/equipos/programarManto', [App\Http\Controllers\EquipoController::class, 'programarManto'])->name('admin.equipos.programarManto')->middleware('auth');

//redes
Route::get('/admin/redes', [App\Http\Controllers\RedController::class, 'index'])->name('admin.redes.index')->middleware('auth');
Route::get('/admin/redes/create', [App\Http\Controllers\RedController::class, 'create'])->name('admin.redes.create')->middleware('auth');
Route::post('/admin/redes/create', [App\Http\Controllers\RedController::class, 'store'])->name('admin.redes.store')->middleware('auth');
Route::get('/admin/redes/listadoEquipos', [App\Http\Controllers\RedController::class, 'listadoEquipos'])->name('admin.redes.listadoEquipos')->middleware('auth');
Route::get('/admin/redes/{id}/configuracionRed', [App\Http\Controllers\RedController::class, 'configuracionRed'])->name('admin.redes.configuracionRed')->middleware('auth');
Route::post('/admin/redes/saveRed/{id}', [RedController::class, 'saveRed'])->name('admin.redes.saveRed')->middleware('auth');


//MARCAS
Route::get('/admin/marcas', [App\Http\Controllers\MarcaController::class, 'index'])->name('admin.marcas.index')->middleware('auth');
