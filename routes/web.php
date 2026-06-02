<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\PuestoController;
use App\Http\Controllers\TipoEquipoController;
use App\Http\Controllers\EquipoController;
Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

//RUTAS Y METODOS PARA REPORTE TECNICO
Route::get('/home', [App\Http\Controllers\AdminController::class, 'index'])->name('home')->middleware('auth'); // Redirige a la vista de administración después del inicio de sesión
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth'); // Nueva ruta para el panel de administración

Route::get('/admin/ReportesTecnicos', [App\Http\Controllers\ReporteTecnicoController::class,'index'])->name('ReportesTecnicos.index')->middleware('auth');
Route::get('/admin/ReportesTecnicos/create', [App\Http\Controllers\ReporteTecnicoController::class,'create'])->name('ReportesTecnicos.create')->middleware('auth');
Route::post('/admin/ReportesTecnicos/create', [App\Http\Controllers\ReporteTecnicoController::class,'store'])->name('ReportesTecnicos.store')->middleware('auth');
Route::get('/admin/ReportesTecnicos/{id}/edit', [App\Http\Controllers\ReporteTecnicoController::class,'edit'])->name('ReportesTecnicos.edit')->middleware('auth');
Route::get('/admin/ReportesTecnicos/{id}/show', [App\Http\Controllers\ReporteTecnicoController::class,'show'])->name('ReportesTecnicos.show')->middleware('auth'); // Nueva ruta para mostrar un reporte técnico específico
Route::put('/admin/ReportesTecnicos/{id}', [App\Http\Controllers\ReporteTecnicoController::class,'update'])->name('ReportesTecnicos.update')->middleware('auth');
Route::get('/admin/ReportesTecnicos/{id}/pdf',[App\Http\Controllers\ReporteTecnicoController::class,'pdf'])->name('reportes.pdf');
Route::delete('/admin/ReportesTecnicos/{id}', [App\Http\Controllers\ReporteTecnicoController::class,'destroy'])->name('ReportesTecnicos.destroy')->middleware('auth');

//RUTAS Y METODOS PARA CONSTANCIA DE ACEPTACIÓN DE EQUIPO
Route::get('/admin/ResponsabilidadEquipos', [App\Http\Controllers\ResponsabilidadEquipoController::class,'index'])->name('ResponsabilidadEquipos.index')->middleware('auth'); // Nueva ruta para la constancia de aceptación de equipo
Route::get('/admin/ResponsabilidadEquipos/create', [App\Http\Controllers\ResponsabilidadEquipoController::class,'create'])->name('ResponsabilidadEquipos.create')->middleware('auth'); // Nueva ruta para mostrar el formulario de creación de constancia de aceptación de equipo
Route::post('/admin/ResponsabilidadEquipos/create', [App\Http\Controllers\ResponsabilidadEquipoController::class,'store'])->name('ResponsabilidadEquipos.store')->middleware('auth'); // Nueva ruta para guardar la constancia de aceptación de equipo creada
Route::get('/admin/ResponsabilidadEquipos/{id}/edit', [App\Http\Controllers\ResponsabilidadEquipoController::class,'edit'])->name('ResponsabilidadEquipos.edit')->middleware('auth'); // Nueva ruta para mostrar el formulario de edición de una constancia de aceptación de equipo específica
Route::get('/admin/ResponsabilidadEquipos/{id}/show', [App\Http\Controllers\ResponsabilidadEquipoController::class,'show'])->name('ResponsabilidadEquipos.show')->middleware('auth'); // Nueva ruta para mostrar una constancia de aceptación de equipo específica
Route::get('/admin/ResponsabilidadEquipos/{id}/pdf',[App\Http\Controllers\ResponsabilidadEquipoController::class,'pdf'])->name('ResponsabilidadEquipos.pdf'); // Nueva ruta para generar el PDF de la constancia
Route::put('/admin/ResponsabilidadEquipos/{id}', [App\Http\Controllers\ResponsabilidadEquipoController::class,'update'])->name('ResponsabilidadEquipos.update')->middleware('auth'); // Nueva ruta para actualizar una constancia de aceptación de equipo específica
Route::delete('/admin/ResponsabilidadEquipos/{id}', [App\Http\Controllers\ResponsabilidadEquipoController::class,'destroy'])->name('ResponsabilidadEquipos.destroy')->middleware('auth'); // Nueva ruta para eliminar una const





//MODULO AGREGAR EMPLEADOS
Route::get('/admin/empleados', [App\Http\Controllers\EmpleadoController::class, 'index'])->name('empleados.index')->middleware('auth');
Route::get('/admin/empleados/create', [App\Http\Controllers\EmpleadoController::class, 'create'])->name('empleados.create')->middleware('auth');
Route::post('/admin/empleados/create', [App\Http\Controllers\EmpleadoController::class, 'store'])->name('empleados.store')->middleware('auth');
Route::get('/admin/empleados/{id}/edit', [App\Http\Controllers\EmpleadoController::class, 'edit'])->name('empleados.edit')->middleware('auth');
Route::get('/admin/empleados/{id}/show', [App\Http\Controllers\EmpleadoController::class, 'show'])->name('empleados.show')->middleware('auth');
Route::put('/admin/empleados/{id}', [App\Http\Controllers\EmpleadoController::class, 'update'])->name('empleados.update')->middleware('auth');
Route::delete('/admin/empleados/{id}', [App\Http\Controllers\EmpleadoController::class, 'destroy'])->name('empleados.destroy')->middleware('auth');


//DEPARTAMENTO,PUESTOS Y EQUIPOS
Route::resource('/admin/departamentos', DepartamentoController::class)->except(['create', 'edit', 'show']);
Route::resource('/admin/puestos', PuestoController::class)->except(['create', 'edit', 'show']);
Route::resource('/admin/tipos_equipo',TipoEquipoController::class)->except(['create','edit','show']);
Route::get('/admin/equipos',[App\Http\Controllers\EquipoController::class, 'index'])->name('equipos.index')->middleware('auth');
Route::get('/admin/equipos/create',[App\Http\Controllers\EquipoController::class, 'create'])->name('equipos.create')->middleware('auth');
Route::post('/admin/equipos/create',[App\Http\Controllers\EquipoController::class, 'store'])->name('equipos.store')->middleware('auth');
Route::get('/admin/equipos/{id}/edit', [App\Http\Controllers\EquipoController::class, 'edit'])->name('equipos.edit')->middleware('auth');
Route::delete('/admin/equipos/{id}', [App\Http\Controllers\EquipoController::class, 'destroy'])->name('equipos.destroy')->middleware('auth');
Route::put('/admin/equipos/{id}', [App\Http\Controllers\EquipoController::class, 'update'])->name('equipos.update')->middleware('auth');



//MODULO INVENTARIO BODEGA RUTAS
Route::get('/admin/inventarios', [App\Http\Controllers\InventarioController::class, 'index'])->name('inventarios.index')->middleware('auth');
Route::get('/admin/inventarios/create', [App\Http\Controllers\InventarioController::class, 'create'])->name('inventarios.create')->middleware('auth');
Route::post('/admin/inventarios', [App\Http\Controllers\InventarioController::class, 'store'])->name('inventarios.store')->middleware('auth');
Route::get('/admin/inventarios/{id}/edit', [App\Http\Controllers\InventarioController::class, 'edit'])->name('inventarios.edit')->middleware('auth');
Route::put('/admin/inventarios/{id}', [App\Http\Controllers\InventarioController::class, 'update'])->name('inventarios.update')->middleware('auth');
Route::delete('/admin/inventarios/{id}', [App\Http\Controllers\InventarioController::class, 'destroy'])->name('inventarios.destroy')->middleware('auth');