<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ReporteTecnico;
use App\Models\Empleado;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ReporteTecnicoController extends Controller
{
    /**
     * Mostrar listado de reportes técnicos
     */
    public function index()
    {
        // Obtener reportes con relaciones:
        // empleado,equipo,tipo de equipo
        $reportestecnicos = ReporteTecnico::with(['empleado', 'equipo.tipo'])->get();

        // Retornar vista con datos
        return view('admin.ReportesTecnicos.index', compact('reportestecnicos'));
    }

    
    public function create()
    {
        // Obtener empleados (solo campos necesarios para select)
        $empleados = Empleado::select('id', 'nombre', 'codigo_empleado')->get();

        // Obtener equipos con su tipo relacionado
        $equipos = Equipo::with('tipo')->get();

        
        return view('admin.ReportesTecnicos.create', compact('empleados', 'equipos'));
    }

    
    public function store(Request $request)
    {
        // Validación de datos del formulario
        $request->validate([
            'fecha_reporte'             => 'required|date',
            'empleado_id'               => 'required|exists:empleados,id',
            'equipo_id'                 => 'required|exists:equipos,id',
            'tecnico_responsable'       => 'required|string|max:255',
            'requiere_cambio'           => 'required|in:SI,NO',
            'detalle_problema'          => 'required|string',
            'detalle_solucion'          => 'required|string',
            'firma_jefesoporte'         => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'firma_jefeinfraestructura' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // Se usa db::transaction para evitar datos inconsistentes
        DB::transaction(function () use ($request) {

            // Crear instancia del modelo
            $reportetecnico = new ReporteTecnico();

            // Asignacion de llaves foraneas
            $reportetecnico->empleado_id = $request->empleado_id;
            $reportetecnico->equipo_id   = $request->equipo_id;

            // Datos principales del reporte
            $reportetecnico->fecha_reporte       = $request->fecha_reporte;
            $reportetecnico->tecnico_responsable = $request->tecnico_responsable;
            $reportetecnico->requiere_cambio     = $request->requiere_cambio;
            $reportetecnico->detalle_problema    = $request->detalle_problema;
            $reportetecnico->detalle_solucion    = $request->detalle_solucion;

            /**
             * Procesamiento de firma jefe de soporte
             * Se guarda el archivo en storage/app/public/firmas
             */
            if ($request->hasFile('firma_jefesoporte')) {
                $archivo = $request->file('firma_jefesoporte');
                $nombreArchivo = time() . '_jefesoporte.' . $archivo->getClientOriginalExtension();

                $reportetecnico->firma_jefesoporte =
                    $archivo->storeAs('firmas', $nombreArchivo, 'public');
            }

            /**
             * Procesamiento de firma jefe de infraestructura
             */
            if ($request->hasFile('firma_jefeinfraestructura')) {
                $archivo = $request->file('firma_jefeinfraestructura');
                $nombreArchivo = time() . '_jefeinfraestructura.' . $archivo->getClientOriginalExtension();

                $reportetecnico->firma_jefeinfraestructura =
                    $archivo->storeAs('firmas', $nombreArchivo, 'public');
            }

            // Guardar reporte en base de datos
            $reportetecnico->save();

            /**
             * Regla de negocio:
             * Si el equipo requiere cambio, se marca como dañado
             */
            if ($request->requiere_cambio === 'SI') {
                Equipo::where('id', $request->equipo_id)
                    ->update(['estado' => 'Dañado']);
            }
        });

        // Redirección con mensaje de éxito
        return redirect()->route('ReportesTecnicos.index')
            ->with('mensaje', 'Reporte técnico creado exitosamente.')
            ->with('icono', 'success');
    }

    /**
     * Mostrar un reporte técnico específico
     */
    public function show($id)
    {
        // Buscar reporte con relaciones
        $reporteTecnico = ReporteTecnico::with(['empleado', 'equipo.tipo'])
            ->findOrFail($id);

        return view('admin.ReportesTecnicos.show', compact('reporteTecnico'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        // Buscar reporte
        $reporteTecnico = ReporteTecnico::findOrFail($id);

        // Listado de empleados y equipos para selects
        $empleados = Empleado::select('id', 'nombre', 'codigo_empleado')->get();
        $equipos   = Equipo::with('tipo')->get();

        return view('admin.ReportesTecnicos.edit', compact(
            'reporteTecnico',
            'empleados',
            'equipos'
        ));
    }

    /**
     * Actualizar reporte técnico
     */
    public function update(Request $request, $id)
    {
        // Validación igual que en store
        $request->validate([
            'fecha_reporte'             => 'required|date',
            'empleado_id'               => 'required|exists:empleados,id',
            'equipo_id'                 => 'required|exists:equipos,id',
            'tecnico_responsable'       => 'required|string|max:255',
            'requiere_cambio'           => 'required|in:SI,NO',
            'detalle_problema'          => 'required|string',
            'detalle_solucion'          => 'required|string',
            'firma_jefesoporte'         => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'firma_jefeinfraestructura' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // Transacción para actualización segura
        DB::transaction(function () use ($request, $id) {

            // Buscar reporte existente
            $reportetecnico = ReporteTecnico::findOrFail($id);

            // Actualización de datos principales
            $reportetecnico->empleado_id         = $request->empleado_id;
            $reportetecnico->equipo_id           = $request->equipo_id;
            $reportetecnico->fecha_reporte       = $request->fecha_reporte;
            $reportetecnico->tecnico_responsable = $request->tecnico_responsable;
            $reportetecnico->requiere_cambio     = $request->requiere_cambio;
            $reportetecnico->detalle_problema    = $request->detalle_problema;
            $reportetecnico->detalle_solucion    = $request->detalle_solucion;

            // Firma soporte (si se actualiza)
            if ($request->hasFile('firma_jefesoporte')) {
                $archivo = $request->file('firma_jefesoporte');
                $nombreArchivo = time() . '_jefesoporte.' . $archivo->getClientOriginalExtension();

                $reportetecnico->firma_jefesoporte =
                    $archivo->storeAs('firmas', $nombreArchivo, 'public');
            }

            // Firma infraestructura (si se actualiza)
            if ($request->hasFile('firma_jefeinfraestructura')) {
                $archivo = $request->file('firma_jefeinfraestructura');
                $nombreArchivo = time() . '_jefeinfraestructura.' . $archivo->getClientOriginalExtension();

                $reportetecnico->firma_jefeinfraestructura =
                    $archivo->storeAs('firmas', $nombreArchivo, 'public');
            }

            // Guardar cambios
            $reportetecnico->save();

            // Regla de negocio: marcar equipo dañado si aplica
            if ($request->requiere_cambio === 'SI') {
                Equipo::where('id', $request->equipo_id)
                    ->update(['estado' => 'Dañado']);
            }
        });

        return redirect()->route('ReportesTecnicos.index')
            ->with('mensaje', 'Reporte técnico actualizado exitosamente.')
            ->with('icono', 'success');
    }

    /**
     * Eliminar reporte técnico
     */
    public function destroy($id)
    {
        // Buscar reporte
        $reporteTecnico = ReporteTecnico::findOrFail($id);

        // Eliminar firma de soporte si existe
        if ($reporteTecnico->firma_jefesoporte) {
            Storage::disk('public')->delete($reporteTecnico->firma_jefesoporte);
        }

        // Eliminar firma de infraestructura si existe
        if ($reporteTecnico->firma_jefeinfraestructura) {
            Storage::disk('public')->delete($reporteTecnico->firma_jefeinfraestructura);
        }

        // Eliminar registro
        $reporteTecnico->delete();

        return redirect()->route('ReportesTecnicos.index')
            ->with('mensaje', 'Reporte técnico eliminado exitosamente.')
            ->with('icono', 'success');
    }

    /**
     * Generar PDF del reporte técnico
     */
    public function pdf($id)
    {
        // Obtener reporte con relaciones
        $reporteTecnico = ReporteTecnico::with(['empleado', 'equipo.tipo'])
            ->findOrFail($id);

        // Generar PDF usando vista
        $pdf = Pdf::loadView('admin.ReportesTecnicos.pdf', compact('reporteTecnico'));

        // Descargar o visualizar PDF en navegador
        return $pdf->stream('ReporteTecnico_' . $reporteTecnico->id . '.pdf');
    }
}