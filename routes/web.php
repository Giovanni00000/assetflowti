<?php

use Illuminate\Support\Facades\Route;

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



//MODULO INVENTARIO RUTAS
Route::get('/admin/inventario', [App\Http\Controllers\InventarioController::class, 'index'])->name('inventarios.index')->middleware('auth');
Route::get('/admin/inventario/create', [App\Http\Controllers\InventarioController::class, 'create'])->name('inventarios.create')->middleware('auth');
Route::post('/admin/inventario', [App\Http\Controllers\InventarioController::class, 'store'])->name('inventarios.store')->middleware('auth');
Route::get('/admin/inventarios/{id}/edit', [App\Http\Controllers\InventarioController::class, 'edit'])->name('inventarios.edit')->middleware('auth');
Route::put('/admin/inventarios/{id}', [App\Http\Controllers\InventarioController::class, 'update'])->name('inventarios.update')->middleware('auth');
Route::delete('/admin/inventarios/{id}', [App\Http\Controllers\InventarioController::class, 'destroy'])->name('inventarios.destroy')->middleware('auth');
