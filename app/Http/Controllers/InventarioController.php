<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //fubcion de mostrar los equipos en la vista index
    public function index()
    {
        $inventarios = Inventario::all();
        //return response()->json($inventarios);
        return view('admin.inventarios.index', compact('inventarios'));
    }

    /**
     * Show the form for creating a new resource.
     */

    //funcion para mostrar el formulario de creacion de equipos
    public function create()
    {
        return view('admin.inventarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    //funcion para guardar el nuevo equipo en la base de datos
    public function store(Request $request)
    {
        $request->validate([ 
            //validacion de los campos
            'CIA' => 'required|string|max:255',
            'Centro' => 'required|string|max:255',
            'Area' => 'required|string|max:255',
            'Tipo_Equipo' => 'required|string|max:255',
            'Marca' => 'required|string|max:255',
            'Modelo' => 'required|string|max:255',
            'Serie' => 'required|string|max:255',
            'Correlativo' => 'required|integer',
            'Activo' => 'required|string|max:255',
            'Fin_Garantia' => 'required|date',
            'Host_Name' => 'required|string|max:255',
            'Empleado_Asignado' => 'required|string|max:255',
            'Equipo_Alquilado' => 'required|string|max:2',
            'Estado' => 'required|string|max:255',
            'Mantenimiento_Por' => 'required|string|max:255',
            'Fecha_Mantenimiento' => 'required|date',
        ]);

        //creacion de equipo nuevos y guardado en la base de datos
        $Inventario = new \App\Models\Inventario();
        $Inventario->CIA = $request->CIA;
        $Inventario->Centro = $request->Centro;
        $Inventario->Area = $request->Area;
        $Inventario->Tipo_Equipo = $request->Tipo_Equipo;
        $Inventario->Marca = $request->Marca;
        $Inventario->Modelo = $request->Modelo;
        $Inventario->Serie = $request->Serie;
        $Inventario->Correlativo = $request->Correlativo;
        $Inventario->Activo = $request->Activo;
        $Inventario->Fin_Garantia = $request->Fin_Garantia;
        $Inventario->Host_Name = $request->Host_Name;
        $Inventario->Empleado_Asignado = $request->Empleado_Asignado;
        $Inventario->Equipo_Alquilado = $request->Equipo_Alquilado;
        $Inventario->Estado = $request->Estado;
        $Inventario->Mantenimiento_Por = $request->Mantenimiento_Por;
        $Inventario->Fecha_Mantenimiento = $request->Fecha_Mantenimiento;
        $Inventario->save();
        return redirect()->route('inventarios.index')->with('success', 'Equipo creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventario $inventario)
    {
        //
    }

 
    public function edit($id)
    {
        //funcion de mostrar el formulario de editar equipos
        $inventario = Inventario::findOrFail($id);
        return view('admin.inventarios.edit', compact('inventario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //funcion para editar los equipo en la base de datos
        $request->validate([ 
            'CIA' => 'required|string|max:255',
            'Centro' => 'required|string|max:255',
            'Area' => 'required|string|max:255',
            'Tipo_Equipo' => 'required|string|max:255',
            'Marca' => 'required|string|max:255',
            'Modelo' => 'required|string|max:255',
            'Serie' => 'required|string|max:255',
            'Correlativo' => 'required|integer',
            'Activo' => 'required|string|max:255',
            'Fin_Garantia' => 'required|date',
            'Host_Name' => 'required|string|max:255',
            'Empleado_Asignado' => 'required|string|max:255',
            'Equipo_Alquilado' => 'required|string|max:2',
            'Estado' => 'required|string|max:255',
            'Mantenimiento_Por' => 'required|string|max:255',
            'Fecha_Mantenimiento' => 'required|date',
        ]);

        $inventario = Inventario::findOrFail($id);
        $inventario->CIA = $request->CIA;
        $inventario->Centro = $request->Centro;
        $inventario->Area = $request->Area;
        $inventario->Tipo_Equipo = $request->Tipo_Equipo;
        $inventario->Marca = $request->Marca;
        $inventario->Modelo = $request->Modelo;
        $inventario->Serie = $request->Serie;
        $inventario->Correlativo = $request->Correlativo;
        $inventario->Activo = $request->Activo;
        $inventario->Fin_Garantia = $request->Fin_Garantia;
        $inventario->Host_Name = $request->Host_Name;
        $inventario->Empleado_Asignado = $request->Empleado_Asignado;
        $inventario->Equipo_Alquilado = $request->Equipo_Alquilado;
        $inventario->Estado = $request->Estado;
        $inventario->Mantenimiento_Por = $request->Mantenimiento_Por;
        $inventario->Fecha_Mantenimiento = $request->Fecha_Mantenimiento;
        $inventario->save();

        return redirect()->route('inventarios.index')->with('success', 'Equipo actualizado exitosamente.');
    }

    //funcion para eliminar equipos de la base de datos
    public function destroy(Request $request, $id){
        //echo "Eliminar equipo con ID: " . $id;
        $inventario = Inventario::findOrFail($id);
        $inventario->delete();
        return redirect()->route('inventarios.index')->with('message', 'Equipo eliminado exitosamente.')->with('icono', 'success');
    }


    public function reporte()
{
    $inventarios = Inventario::all();

    return view('reportes.inventario', compact('inventarios'));
}

    public function pdf()
{
    $inventarios = Inventario::all();

    $pdf = Pdf::loadView('reportes.inventario', compact('inventarios'));

    return $pdf->download('inventario.pdf');
}
}