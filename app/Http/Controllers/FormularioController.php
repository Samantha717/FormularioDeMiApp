<?php

namespace App\Http\Controllers;

use App\Models\Formulario;
use Illuminate\Http\Request;

class FormularioController extends Controller
{
    // Mostrar todos los formularios
    public function index()
    {
        $formularios = Formulario::all();
        return view('formulario.index', compact('formularios'));
    }

    // Mostrar el formulario de creación
    public function create()
    {
        return view('formulario.create');
    }

    // Guardar un nuevo formulario
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email',
            'telefono' => 'required'
        ]);

        Formulario::create($request->all());
        return redirect()->route('formulario.index');
    }

    // Mostrar el formulario de edición
    public function edit($id)
    {
        $formulario = Formulario::findOrFail($id);
        return view('formulario.edit', compact('formulario'));
    }

    // Actualizar el formulario
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email',
            'telefono' => 'required'
        ]);

        $formulario = Formulario::findOrFail($id);
        $formulario->update($request->all());
        return redirect()->route('formulario.index');
    }

    // Eliminar un formulario
    public function destroy($id)
    {
        $formulario = Formulario::findOrFail($id);
        $formulario->delete();
        return redirect()->route('formulario.index');
    }
}
