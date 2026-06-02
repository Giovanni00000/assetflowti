<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;

// Definición del controlador DepartamentoController
class DepartamentoController extends Controller
{
    /**
     * Mostrar todos los departamentos registrados
     */
    public function index()
    {
        // Obtener todos los registros de la tabla departamentos
        $departamentos = Departamento::all();

        // Retornar la vista index y enviar la variable departamentos
        return view('admin.departamentos.index', compact('departamentos'));
    }

    /**
     * Guardar un nuevo departamento
     */
    public function store(Request $request)
    {
        // Validar los datos enviados desde el formulario
        $request->validate([
            // El nombre es obligatorio, único y con máximo 255 caracteres
            'nombre' => 'required|unique:departamentos,nombre|max:255'
        ]);

        // Crear un nuevo departamento usando los datos del formulario
        Departamento::create($request->all());

        // Redireccionar hacia atrás con mensaje de éxito
        return redirect()->back()
            ->with('mensaje', 'Departamento creado correctamente.')
            ->with('icono', 'success');
    }

    /**
     * Actualizar un departamento existente
     */
    public function update(Request $request, $id)
    {
        // Validar los datos enviados
        $request->validate([
            // Validar nombre obligatorio, máximo 255 caracteres
            // y único excepto el registro actual
            'nombre' => 'required|max:255|unique:departamentos,nombre,'.$id
        ]);

        // Buscar el departamento por ID
        // Si no existe, Laravel mostrará error 404
        $depto = Departamento::findOrFail($id);

        // Actualizar el departamento con los nuevos datos
        $depto->update($request->all());

        // Redireccionar hacia atrás con mensaje de éxito
        return redirect()->back()
            ->with('mensaje', 'Departamento actualizado correctamente.')
            ->with('icono', 'success');
    }

    /**
     * Eliminar un departamento
     */
    public function destroy($id)
    {
        // Buscar el departamento por ID
        $depto = Departamento::findOrFail($id);

        // Verificar si el departamento tiene empleados relacionados
        if($depto->empleados()->count() > 0) {

            // Si tiene empleados asignados, no permitir eliminación
            return redirect()->back()
                ->with('mensaje', 'No se puede eliminar, tiene empleados asignados.')
                ->with('icono', 'error');
        }

        // Eliminar el departamento
        $depto->delete();

        // Redireccionar con mensaje de éxito
        return redirect()->back()
            ->with('mensaje', 'Departamento eliminado.')
            ->with('icono', 'success');
    }
}