<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ResponsabilidadEquipo;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ResponsabilidadEquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $constancias = ResponsabilidadEquipo::all(); // Obtiene todas las constancias de aceptación de equipo de la base de datos
        return view('admin.ResponsabilidadEquipos.index', compact('constancias')); // Retorna la vista para la constancia de aceptación de equipo
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('admin.ResponsabilidadEquipos.create'); // Retorna la vista para crear una nueva constancia de aceptación de equipo
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'numero_documento' => 'required',
            'equipo' => 'required',
            'cantidad' => 'required|integer',
            'marca_modelo' => 'required',
            'serie_mac' => 'required',
            'correlativo_ti' => 'required',
            
            'nombre_empleado' => 'required',
            'fecha_contratacion' => 'required|date',
            "puesto" => 'required',
            'puesto' => 'required',
            'ubicacion' => 'required',
            'identidad_empleado' => 'required',
            'lugar_firma' => 'required',
            'fecha_firma' => 'required|date',
            'firma_colaborador' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'firma_entregadoTI' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'firma_autorizado' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $constancia = new ResponsabilidadEquipo();
        $constancia->numero_documento = $request->numero_documento;
        $constancia->equipo = $request->equipo;
        $constancia->cantidad = $request->cantidad;
        $constancia->marca_modelo = $request->marca_modelo;
        $constancia->serie_mac = $request->serie_mac;
        $constancia->correlativo_ti = $request->correlativo_ti;
        $constancia->observaciones=$request->observaciones;
        $constancia->nombre_empleado = $request->nombre_empleado;
        $constancia->fecha_contratacion = $request->fecha_contratacion;
        $constancia->puesto = $request->puesto;
        $constancia->ubicacion = $request->ubicacion;
        $constancia->identidad_empleado = $request->identidad_empleado;
        $constancia->lugar_firma = $request->lugar_firma;
        $constancia->fecha_firma = $request->fecha_firma;

       
        // Firma colaborador
if($request->hasFile('firma_colaborador')){

    $archivo = $request->file('firma_colaborador');

    $nombreArchivo = time().'_colaborador.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $constancia->firma_colaborador = $ruta;
}

// Firma jefe infraestructura
if($request->hasFile('firma_entregadoTI')){

    $archivo = $request->file('firma_entregadoTI');

    $nombreArchivo = time().'_entregadoTI.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $constancia->firma_entregadoTI = $ruta;
}

// Firma autorizado
if($request->hasFile('firma_autorizado')){

    $archivo = $request->file('firma_autorizado');

    $nombreArchivo = time().'_autorizado.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $constancia->firma_autorizado = $ruta;
}
     $constancia->save();
        return redirect()->route('ResponsabilidadEquipos.index')->with('mensaje', 'Reporte técnico creado exitosamente.')
        ->with('icono','success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $constancia = ResponsabilidadEquipo::findOrFail($id);

    return view('admin.ResponsabilidadEquipos.show', compact('constancia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $constancia = ResponsabilidadEquipo::findOrFail($id);

        return view('admin.ResponsabilidadEquipos.edit', compact('constancia')); // Ret
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

    request()->validate([
        'numero_documento' => 'required',
        'equipo' => 'required',
        'cantidad' => 'required|integer',
        'marca_modelo' => 'required',
        'serie_mac' => 'required',
        'correlativo_ti' => 'required',
        
        'nombre_empleado' => 'required',
        'fecha_contratacion' => 'required|date',
        "puesto" => 'required',
        
        'ubicacion' => 'required',
        'identidad_empleado' => 'required',
        'lugar_firma' => 'required',
        'fecha_firma' => 'required|date',
        'firma_colaborador' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'firma_entregadoTI' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'firma_autorizado' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        
    ]);
        $constancia = ResponsabilidadEquipo::findOrFail($id);
        $constancia->numero_documento = $request->numero_documento;
        $constancia->equipo = $request->equipo;
        $constancia->cantidad = $request->cantidad;
        $constancia->marca_modelo = $request->marca_modelo;
        $constancia->serie_mac = $request->serie_mac;
        $constancia->correlativo_ti = $request->correlativo_ti;
        $constancia->observaciones=$request->observaciones;
        $constancia->nombre_empleado = $request->nombre_empleado;
        $constancia->fecha_contratacion = $request->fecha_contratacion;
        $constancia->puesto = $request->puesto;
        $constancia->ubicacion = $request->ubicacion;
        $constancia->identidad_empleado = $request->identidad_empleado;
        $constancia->lugar_firma = $request->lugar_firma;
        $constancia->fecha_firma = $request->fecha_firma;
        $constancia->firma_colaborador = $request->firma_colaborador;
        $constancia->firma_entregadoTI = $request->firma_entregadoTI;
        $constancia->firma_autorizado = $request->firma_autorizado;


if($request->hasFile('firma_colaborador')){

    // borrar imagen anterior
    if($constancia->firma_colaborador){
        Storage::disk('public')->delete($constancia->firma_colaborador);
    }

    $archivo = $request->file('firma_colaborador');

    $nombreArchivo = time().'_colaborador.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $constancia->firma_colaborador = $ruta;
}

// Actualizar firma de entregadoTI
if($request->hasFile('firma_entregadoTI')){

    if($constancia->firma_entregadoTI){
        Storage::disk('public')->delete($constancia->firma_entregadoTI);
    }

    $archivo = $request->file('firma_entregadoTI');

    $nombreArchivo = time().'_entregadoTI.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $constancia->firma_entregadoTI = $ruta;
}
if($request->hasFile('firma_autorizado')){

    if($constancia->firma_autorizado){
        Storage::disk('public')->delete($constancia->firma_autorizado);
    }

    $archivo = $request->file('firma_autorizado');

    $nombreArchivo = time().'_autorizado.'.$archivo->getClientOriginalExtension();

    $ruta = $archivo->storeAs('firmas', $nombreArchivo, 'public');

    $constancia->firma_autorizado = $ruta;
}
 $constancia->save();
        return redirect()->route('ResponsabilidadEquipos.index')
        ->with('mensaje', 'Constancia actualizada exitosamente.')
        ->with('icono','success');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $constancia = ResponsabilidadEquipo::findOrFail($id); // Busca la constancia de aceptación de equipo por su ID
        $constancia->delete(); // Elimina la constancia de aceptación de equipo de la base de datos
        return redirect()->route('ResponsabilidadEquipos.index')->with('success', 'Constancia de aceptación de equipo eliminada exitosamente.'); // Redirige a la vista de constancias
           
    }

    public function pdf($id)
    {
        $constancia = ResponsabilidadEquipo::findOrFail($id); // Busca la constancia de aceptación de equipo por su ID

        $pdf = Pdf::loadView('admin.ResponsabilidadEquipos.pdf', compact('constancia')); // Carga la vista para el PDF y le pasa la constancia de aceptación de equipo

        return $pdf->stream('constancia_aceptacion_equipo.pdf'); // Descarga el PDF generado con un nombre específico

        }
}
