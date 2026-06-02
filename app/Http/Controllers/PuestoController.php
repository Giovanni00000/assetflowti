<?php

namespace App\Http\Controllers;

use App\Models\Puesto;
use Illuminate\Http\Request;

class PuestoController extends Controller
{
    public function index() {
        $puestos = Puesto::all();
        return view('admin.puestos.index', compact('puestos'));
    }

    public function store(Request $request) {
        $request->validate(['nombre' => 'required|unique:puestos,nombre|max:255']);
        Puesto::create($request->all());
        return redirect()->back()->with('mensaje', 'Puesto creado.')->with('icono', 'success');
    }

    public function update(Request $request, $id) {
        $request->validate(['nombre' => 'required|max:255|unique:puestos,nombre,'.$id]);
        Puesto::findOrFail($id)->update($request->all());
        return redirect()->back()->with('mensaje', 'Puesto actualizado.')->with('icono', 'success');
    }

    public function destroy($id) {
        $puesto = Puesto::findOrFail($id);
        if($puesto->empleados()->count() > 0) {
            return redirect()->back()->with('mensaje', 'Puesto en uso por empleados.')->with('icono', 'error');
        }
        $puesto->delete();
        return redirect()->back()->with('mensaje', 'Puesto eliminado.')->with('icono', 'success');
    }
}