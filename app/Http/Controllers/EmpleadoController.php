<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Departamento;
use App\Models\Puesto;
use Illuminate\Http\Request;


class EmpleadoController extends Controller
{
    
    public function index(Request $request)
    {
        // Capturar el valor del buscador enviado desde la vista
        $buscar = $request->buscar;

        // Obtener empleados junto con sus relaciones:
        // departamento y puesto
        $empleados = Empleado::with([
            'departamento',
            'puesto'
        ])

        // Ejecutar búsqueda solo si existe texto en $buscar
        ->when($buscar, function ($query) use ($buscar) {

            // Buscar por nombre o código de empleado
            $query->where('nombre', 'like', "%$buscar%")
                  ->orWhere('codigo_empleado', 'like', "%$buscar%");
        })

        // Mostrar 10 registros por página
        ->paginate(10);

        // Retornar vista index enviando variables
        return view(
            'admin.empleados.index',
            compact(
                'empleados',
                'buscar'
            )
        );
    }

    /**
     * Mostrar formulario para crear empleado
     */
    public function create()
    {
        // Obtener todos los departamentos
        $departamentos = Departamento::all();

        // Obtener todos los puestos
        $puestos = Puesto::all();

        // Retornar vista create con la información necesaria
        return view(
            'admin.empleados.create',
            compact(
                'departamentos',
                'puestos'
            )
        );
    }

    /**
     * Guardar nuevo empleado en la base de datos
     */
    public function store(Request $request)
    {
        // Validar datos del formulario
        $request->validate([

            // Código obligatorio y único
            'codigo_empleado' => 'required|unique:empleados',

            // Nombre obligatorio
            'nombre' => 'required',

            // Fecha de contratación obligatoria
            'fecha_contratacion' => 'required',

            // Identidad opcional
            'identidad' => 'nullable',

            // Departamento obligatorio
            'departamento_id' => 'required',

            // Puesto obligatorio
            'puesto_id' => 'required'

        ]);

        // Crear nuevo empleado usando los datos del formulario
        Empleado::create($request->all());

        // Redireccionar al listado de empleados con mensaje
        return redirect()
            ->route('empleados.index')
            ->with(
                'mensaje',
                'Empleado registrado correctamente'
            );
    }

    /**
     * Mostrar información detallada de un empleado
     */
    public function show($id)
    {
        // Buscar empleado junto con sus relaciones
        $empleado = Empleado::with([
            'departamento',
            'puesto'
        ])->findOrFail($id);

        // Retornar vista show
        return view(
            'admin.empleados.show',
            compact('empleado')
        );
    }

    /**
     * Mostrar formulario para editar empleado
     */
    public function edit($id)
    {
        // Buscar empleado por ID
        $empleado = Empleado::findOrFail($id);

        // Obtener departamentos
        $departamentos = Departamento::all();

        // Obtener puestos
        $puestos = Puesto::all();

        // Retornar vista edit con datos necesarios
        return view(
            'admin.empleados.edit',
            compact(
                'empleado',
                'departamentos',
                'puestos'
            )
        );
    }

    /**
     * Actualizar información de un empleado
     */
    public function update(Request $request, $id)
    {
        // Buscar empleado
        $empleado = Empleado::findOrFail($id);

        // Validar información
        $request->validate([

            // Código obligatorio y único
            // excepto el registro actual
            'codigo_empleado' => 'required|unique:empleados,codigo_empleado,' . $id,

            // Nombre obligatorio
            'nombre' => 'required',

            // Fecha obligatoria
            'fecha_contratacion' => 'required',

            // Departamento obligatorio
            'departamento_id' => 'required',

            // Puesto obligatorio
            'puesto_id' => 'required'

        ]);

        // Actualizar empleado
        $empleado->update($request->all());

        // Redireccionar con mensaje de éxito
        return redirect()
            ->route('empleados.index')
            ->with(
                'mensaje',
                'Empleado actualizado'
            );
    }

    /**
     * Eliminar empleado
     */
    public function destroy($id)
    {
        // Eliminar empleado por ID
        Empleado::destroy($id);

        // Redireccionar al listado
        return redirect()
            ->route('empleados.index')
            ->with(
                'mensaje',
                'Empleado eliminado'
            );
    }
}
