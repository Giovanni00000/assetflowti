<?php

namespace App\Http\Controllers;
use App\Models\Equipo;
use App\Models\TipoEquipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtener todos los equipos junto con su tipo relacionado
        $equipos=Equipo::with('tipo')->get();
        // Retornar vista index enviando la lista de equipos
        return view('admin.equipos.index',compact('equipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         // Obtener todos los tipos de equipo
        $tipos=TipoEquipo::all();
        return view('admin.equipos.create', compact('tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'correlativo_TI'=>'required|unique:equipos,correlativo_TI',
        // Verificar que el tipo exista en la tabla tipos_equipo
        'tipo_equipo_id'=>'required|exists:tipos_equipo,id',
        'marca' => 'required',
        'modelo'=> 'required',
        'serie'=>'required|unique:equipos,serie',
        'estado'=>'required',
]);
// Crear nuevo equipo usando datos del formulario
        Equipo::create($request->all());

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo agregado al inventario.')->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) 
    { // Buscar equipo por ID
        $equipo = Equipo::findOrFail($id);
           // Obtener todos los tipos de equipo
        $tipos = TipoEquipo::all();
        return view('admin.equipos.edit', compact('equipo', 'tipos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
             // Correlativo obligatorio y único
            // excepto para el registro actual
            'correlativo_TI'  => 'required|unique:equipos,correlativo_TI,'.$id,
            // Verificar que exista el tipo de equipo
            'tipo_equipo_id' => 'required|exists:tipos_equipo,id',
            'marca'          => 'required',
            'modelo'         => 'required',
            'serie'          => 'required|unique:equipos,serie,'.$id,
            'estado'         => 'required',
        ]);

        Equipo::findOrFail($id)->update($request->all());

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo actualizado con éxito.')->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $equipo = Equipo::findOrFail($id);
        // Verificar si el equipo está asignado
        if($equipo->estado === 'Asignado') {
            // No permitir eliminar equipos asignados
            return redirect()->back()->with('mensaje', 'No puedes eliminar un equipo asignado a una constancia activa.')->with('icono', 'error');
        }
        $equipo->delete();
        return redirect()->route('equipos.index')->with('mensaje', 'Equipo removido.');
    }
}
