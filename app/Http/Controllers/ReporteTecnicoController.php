<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ReporteTecnico;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReporteTecnicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reportestecnicos = ReporteTecnico::all(); // Obtiene todos los reportes técnicos de la base de datos
        return view('admin.ReportesTecnicos.index', compact('reportestecnicos')); // Pasa los reportes técnicos a la vista
        //echo $reportesrecnicos; // prueba para visualizar los datos de la tabla de la base
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.ReportesTecnicos.create'); // Retorna la vista para crear un nuevo reporte técnico
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // return response()->json($request->all()); // Devuelve los datos recibidos en la solicitud como respuesta JSON (prueba para verificar los datos enviados desde el formulario)

        request()->validate([
            'fecha_reporte' => 'required|date',
            'codigo_empleado' => 'required',
            'nombre_empleado' => 'required',
            'centro_costo' => 'required',
            'departamento' => 'required',
            'sociedad' => 'required',
            'equipo' => 'required',
            'marca' => 'required',
            'modelo' => 'required',
            'serie' => 'required',
            'tecnico_responsable' => 'required',
            'numero_activo' => 'required',
            'requiere_cambio' => 'required',
            'correlativo_ti' => 'required',
             'firma_jefesoporte' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
'firma_jefeinfraestructura' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            
            

        ]);
        $reportetecnico= new ReporteTecnico();
        $reportetecnico->fecha_reporte = $request->fecha_reporte;
        $reportetecnico->codigo_empleado = $request->codigo_empleado;
        $reportetecnico->nombre_empleado = $request->nombre_empleado;
        $reportetecnico->centro_costo = $request->centro_costo;
        $reportetecnico->departamento = $request->departamento;
        $reportetecnico->sociedad = $request->sociedad;
        $reportetecnico->equipo = $request->equipo;
        $reportetecnico->marca = $request->marca;
        $reportetecnico->modelo = $request->modelo;
        $reportetecnico->serie = $request->serie;
        $reportetecnico->tecnico_responsable = $request->tecnico_responsable;
        $reportetecnico->numero_activo = $request->numero_activo;
        $reportetecnico->requiere_cambio = $request->requiere_cambio;
        $reportetecnico->correlativo_ti = $request->correlativo_ti;
        $reportetecnico->detalle_problema = $request->detalle_problema;
        $reportetecnico->detalle_solucion = $request->detalle_solucion;
        $reportetecnico->firma_jefesoporte = $request->firma_jefesoporte;
        $reportetecnico->firma_jefeinfraestructura = $request->firma_jefeinfraestructura;

            // Firma jefe soporte
if($request->hasFile('firma_jefesoporte')){

    $archivo = $request->file('firma_jefesoporte');

    $nombreArchivo = time().'_jefesoporte.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $reportetecnico->firma_jefesoporte = $ruta;
}

// Firma jefe infraestructura
if($request->hasFile('firma_jefeinfraestructura')){

    $archivo = $request->file('firma_jefeinfraestructura');

    $nombreArchivo = time().'_jefeinfraestructura.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $reportetecnico->firma_jefeinfraestructura = $ruta;
}
        $reportetecnico->save(); // Guarda el nuevo reporte técnico en la base de datos
        // Redirige a la vista de listado de reportes técnicos después de guardar el nuevo reporte
        return redirect()->route('ReportesTecnicos.index')
        ->with('mensaje', 'Reporte técnico creado exitosamente.')
        ->with('icono','success'); // Redirige a la ruta de índice de reportes técnicos con un mensaje de éxito 
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $reporteTecnico = ReporteTecnico::findOrFail($id); // Busca el reporte técnico por su ID, si no lo encuentra, lanza una excepción
        return view('admin.ReportesTecnicos.show', compact('reporteTecnico')); // Retorna la vista para mostrar los detalles del reporte técnico, pasando el reporte técnico encontrado
        //return response()->json($reporteTecnico); // Devuelve el reporte técnico encontrado como respuesta JSON (prueba para verificar los datos obtenidos del reporte técnico específico)
        }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $reporteTecnico = ReporteTecnico::findOrFail($id); // Busca el reporte técnico por su ID, si no lo encuentra, lanza una excepción
        return view('admin.ReportesTecnicos.edit', compact('reporteTecnico')); // Retorna la vista para editar el reporte técnico, pasando el reporte técnico encontrado
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        request()->validate([
            'fecha_reporte' => 'required|date',
            'codigo_empleado' => 'required',
            'nombre_empleado' => 'required',
            'centro_costo' => 'required',
            'departamento' => 'required',
            'sociedad' => 'required',
            'equipo' => 'required',
            'marca' => 'required',
            'modelo' => 'required',
            'serie' => 'required',
            'tecnico_responsable' => 'required',
            'numero_activo' => 'required',
            'requiere_cambio' => 'required',
            'correlativo_ti' => 'required',
            
        ]);

        $reporteTecnico = ReporteTecnico::findOrFail($id); // Busca el reporte técnico por su ID, si no lo encuentra, lanza una excepción
        $reporteTecnico->fecha_reporte = $request->fecha_reporte;
        $reporteTecnico->codigo_empleado = $request->codigo_empleado;
        $reporteTecnico->nombre_empleado = $request->nombre_empleado;
        $reporteTecnico->centro_costo = $request->centro_costo;
        $reporteTecnico->departamento = $request->departamento;
        $reporteTecnico->sociedad = $request->sociedad;
        $reporteTecnico->equipo = $request->equipo;
        $reporteTecnico->marca = $request->marca;
        $reporteTecnico->modelo = $request->modelo;
        $reporteTecnico->serie = $request->serie;
        $reporteTecnico->tecnico_responsable = $request->tecnico_responsable;
        $reporteTecnico->numero_activo = $request->numero_activo;
        $reporteTecnico->requiere_cambio = $request->requiere_cambio;
        $reporteTecnico->correlativo_ti = $request->correlativo_ti;
        $reporteTecnico->detalle_problema = $request->detalle_problema;
        $reporteTecnico->detalle_solucion = $request->detalle_solucion;

         // Actualizar firma jefe soporte
if($request->hasFile('firma_jefesoporte')){

    // borrar imagen anterior
    if($reporteTecnico->firma_jefesoporte){
        Storage::disk('public')->delete($reporteTecnico->firma_jefesoporte);
    }

    $archivo = $request->file('firma_jefesoporte');

    $nombreArchivo = time().'_jefesoporte.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $reporteTecnico->firma_jefesoporte = $ruta;
}

// Actualizar firma jefe infraestructura
if($request->hasFile('firma_jefeinfraestructura')){

    if($reporteTecnico->firma_jefeinfraestructura){
        Storage::disk('public')->delete($reporteTecnico->firma_jefeinfraestructura);
    }

    $archivo = $request->file('firma_jefeinfraestructura');

    $nombreArchivo = time().'_jefeinfraestructura.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $reporteTecnico->firma_jefeinfraestructura = $ruta;
}
        $reporteTecnico->save();
        return redirect()->route('ReportesTecnicos.index')
        ->with('mensaje', 'Reporte técnico creado exitosamente.')
        ->with('icono','success');
        // No se actualizan las firmas en esta función de actualización
        //$reporteTecnico->firma_jefesoporte = null; // No se actual
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $reporteTecnico = ReporteTecnico::findOrFail($id); // Busca el reporte técnico por su ID, si no lo encuentra, lanza una excepción
        $reporteTecnico->delete(); // Elimina el reporte técnico de la base de datos
        return redirect()->route('ReportesTecnicos.index')
        ->with('mensaje', 'Reporte técnico eliminado exitosamente.');
        
    }

public function pdf($id)
    {
        $reporteTecnico = ReporteTecnico::findOrFail($id); // Busca el reporte técnico por su ID, si no lo encuentra, lanza una excepción
        $pdf = Pdf::loadView('admin.ReportesTecnicos.pdf', compact('reporteTecnico')); // Carga la vista para generar el PDF, pasando el reporte técnico encontrado
        return $pdf->stream('ReporteTecnico.pdf'); // Descarga el PDF generado con un nombre basado en el ID del reporte técnico
    }
}
