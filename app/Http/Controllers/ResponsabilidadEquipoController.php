<?php

namespace App\Http\Controllers;

use App\Models\ResponsabilidadEquipo;
use App\Models\Empleado;
use App\Models\Equipo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ResponsabilidadEquipoController extends Controller
{
    public function index()
    {
        // Cargamos la relación del empleado para mostrar su nombre en el listado
        $constancias = ResponsabilidadEquipo::with('empleado','equipos.tipo')->get();
        return view('admin.ResponsabilidadEquipos.index', compact('constancias'));
    }

    public function create()
    {
        // Traemos los empleados y los equipos disponibles con sus tipos
        $empleados = Empleado::select('id', 'nombre', 'codigo_empleado')->get();
        $equipos = Equipo::with('tipo')->where('estado', 'Disponible')->get();

        return view('admin.ResponsabilidadEquipos.create', compact('empleados', 'equipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_documento'   => 'required|unique:responsabilidad_equipos,numero_documento',
            'fecha'              => 'required|date',
            
            'empleado_id'        => 'required|exists:empleados,id',
            'equipos'            => 'required|array|min:1',
            'equipos.*.id'       => 'required|exists:equipos,id',
            'equipos.*.estado'   => 'required|string',
            'equipos.*.obs'      => 'nullable|string',
            'lugar_firma'        => 'nullable|string',
            'fecha_firma'        => 'nullable|date',
            'observacion'      => 'nullable|string',
            'firma_colaborador'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'firma_entregadoTI'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'firma_autorizado'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Usamos una transacción de Base de Datos por seguridad
        DB::transaction(function () use ($request) {
            
            // 1. Buscamos al empleado con sus relaciones de puesto y departamento/ubicación
            $empleado = Empleado::with(['puesto', 'departamento'])->findOrFail($request->empleado_id);

            $constancia = new ResponsabilidadEquipo();
            $constancia->numero_documento = $request->numero_documento;
            $constancia->fecha = $request->fecha;
            $constancia->empleado_id = $request->empleado_id;

            // 2. LLENADO AUTOMÁTICO DE CAMPOS EXIGIDOS POR TU BASE DE DATOS:
            // Extraemos los datos dinámicos del empleado para congelarlos estáticamente en la constancia
            $constancia->puesto = $empleado->puesto->nombre ?? 'Sin Puesto';
            $constancia->ubicacion = $empleado->departamento->nombre ?? 'Sin Ubicación';
            $constancia->identidad_empleado = $empleado->identidad ?? $empleado->codigo_empleado ?? 'N/A';
            
            
            // Campos opcionales de la firma
            $constancia->lugar_firma = $request->lugar_firma ?? 'Oficina TI';
            $constancia->fecha_firma = $request->fecha_firma ?? $request->fecha;
            $constancia->observacion = $request->observacion;

            // Procesar Firmas de archivos
            $firmas = ['firma_colaborador', 'firma_entregadoTI', 'firma_autorizado'];
            foreach ($firmas as $firma) {
                if ($request->hasFile($firma)) {
                    $archivo = $request->file($firma);
                    $nombreArchivo = time() . '_' . $firma . '.' . $archivo->getClientOriginalExtension();
                    $constancia->$firma = $archivo->storeAs('firmas', $nombreArchivo, 'public');
                }
            }

            // Aquí ya no fallará porque todas las columnas requeridas llevan datos válidos
            $constancia->save();

            // Guardar los múltiples equipos en la tabla intermedia 'detalle_constancias'
        foreach ($request->equipos as $item) {
            $constancia->equipos()->attach($item['id'], [
                'estado_entrega' => $item['estado'],
                'observacion'    => $item['obs'] ?? null // Opcional, acepta null
            ]);

            // Actualizar estado en el inventario de equipos
            Equipo::where('id', $item['id'])->update(['estado' => 'Asignado']);
        }
        });

        return redirect()->route('ResponsabilidadEquipos.index')
            ->with('mensaje', 'Constancia registrada.') ->with('icono', 'success');;
            
    }

    public function show($id)
    {
        $constancia = ResponsabilidadEquipo::with(['empleado.puesto', 'empleado.departamento', 'equipos.tipo'])->findOrFail($id);
        return view('admin.ResponsabilidadEquipos.show', compact('constancia'));
    }



    public function edit($id){

        // Buscamos la constancia por su ID y cargamos la relación 'equipos' 
    // junto con los campos de la tabla intermedia (pivot)
    $constancia = ResponsabilidadEquipo::with(['equipos' => function($query) {
        $query->withPivot('estado_entrega', 'observacion');
    }])->findOrFail($id);

    // Retornamos la vista pasándole la información de la constancia
    return view('admin.ResponsabilidadEquipos.edit', compact('constancia'));

    
    }



public function update(Request $request, $id)
{
    // 1. Validar los datos generales y el array de equipos
    $request->validate([
        'numero_documento'   => 'required|unique:responsabilidad_equipos,numero_documento,' . $id,
        'fecha'              => 'required|date',
        'lugar_firma'        => 'nullable|string',
        'fecha_firma'        => 'nullable|date',
        'observacion'        => 'nullable|string',
        'equipos'            => 'required|array|min:1',
        'equipos.*.id'       => 'required|exists:equipos,id',
        'equipos.*.estado'   => 'required|string',
        'equipos.*.obs'      => 'nullable|string',
        'firma_colaborador'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'firma_entregadoTI'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'firma_autorizado'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // 2. Ejecutar todo dentro de una transacción por seguridad
    DB::transaction(function () use ($request, $id) {
        
        // Buscar la constancia existente
        $constancia = ResponsabilidadEquipo::findOrFail($id);

        // Actualizar datos generales del documento
        $constancia->numero_documento = $request->numero_documento;
        $constancia->fecha = $request->fecha;
        $constancia->lugar_firma = $request->lugar_firma;
        $constancia->fecha_firma = $request->fecha_firma;
        $constancia->observacion = $request->observacion;

        // 3. Procesar nuevas firmas (Si suben una nueva, reemplaza la anterior)
        $firmas = ['firma_colaborador', 'firma_entregadoTI', 'firma_autorizado'];
        foreach ($firmas as $firma) {
            if ($request->hasFile($firma)) {
                // Opcional: Aquí podrías usar Storage::delete() para borrar la firma vieja si quisieras limpiar disco.
                $archivo = $request->file($firma);
                $nombreArchivo = time() . '_update_' . $firma . '.' . $archivo->getClientOriginalExtension();
                $constancia->$firma = $archivo->storeAs('firmas', $nombreArchivo, 'public');
            }
        }

        // Guardar cambios en la tabla principal
        $constancia->save();

        // 4. Tu lógica de actualización en la tabla intermedia (Pivot)
        foreach ($request->equipos as $item) {
            $constancia->equipos()->updateExistingPivot($item['id'], [
                'estado_entrega' => $item['estado'],
                'observacion'    => $item['obs'] ?? null // Recuerda que es opcional y acepta null
            ]);
        }
    });

    // 5. Redireccionar al listado con mensaje de éxito
    return redirect()->route('ResponsabilidadEquipos.index')
        ->with('mensaje', 'Constancia actualizada')->with('icono', 'success');;
        
}




    public function destroy($id)
    {
        $constancia = ResponsabilidadEquipo::findOrFail($id);
        
        // Liberar los equipos asociados antes de borrar
        foreach($constancia->equipos as $equipo) {
            $equipo->update(['estado' => 'Disponible']);
        }

        // Borrar archivos de firmas del storage
        $firmas = ['firma_colaborador', 'firma_entregadoTI', 'firma_autorizado'];
        foreach($firmas as $firma) {
            if($constancia->$firma) { Storage::disk('public')->delete($constancia->$firma); }
        }

        $constancia->delete();
        return redirect()->route('ResponsabilidadEquipos.index')->with('mensaje', 'Constancia eliminada.')->with('icono', 'success');;
    }

    public function pdf($id)
    {
        $constancia = ResponsabilidadEquipo::with(['empleado.puesto', 'empleado.departamento', 'equipos.tipo'])->findOrFail($id);
        $pdf = Pdf::loadView('admin.ResponsabilidadEquipos.pdf', compact('constancia'));
        return $pdf->stream('constancia_' . $constancia->numero_documento . '.pdf');
    }
}