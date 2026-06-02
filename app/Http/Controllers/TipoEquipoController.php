<?php

namespace App\Http\Controllers;
use App\Models\TipoEquipo;
use Illuminate\Http\Request;

class TipoEquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipos=TipoEquipo::all();
        return view('admin.tipos_equipo.index',compact('tipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['nombre'=>'required|unique:tipos_equipo,nombre']);
        TipoEquipo::create($request->all());
        return redirect()->back()->with('mensaje', 'Tipo de equipo registrado')->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['nombre'=>'required|unique:tipos_equipo,nombre']);
        TipoEquipo::findOrFail($id)->update($request->all());
        return redirect()->back()->with('mensaje', 'Datos actualizados')->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipo= TipoEquipo::findOrFail($id);
        if($tipo->equipos()->count()>0) {
            return redirect()->back()->with('mensaje', 'Categoria en uso')->with('icono','error');

        }
        $tipo->delete();
        return redirect()->back()->with('mensaje','Categoria eliminada')->with('icono','success');
    }
}
