<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    public function index()
    {
        $carreras = Carrera::all();
        return view('carreras.index', compact('carreras'));
    }

    public function create()
    {
        return view('carreras.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:carreras',
            'codigo' => 'required|string|max:50|unique:carreras',
            'descripcion' => 'nullable|string'
        ], [
            'nombre.required' => 'El nombre de la carrera es obligatorio',
            'nombre.unique' => 'Esta carrera ya existe',
            'codigo.required' => 'El código es obligatorio',
            'codigo.unique' => 'Este código ya está registrado'
        ]);

        Carrera::create($validated);

        return redirect()->route('carreras.index')
                        ->with('success', 'Carrera creada exitosamente');
    }

    public function edit(Carrera $carrera)
    {
        return view('carreras.edit', compact('carrera'));
    }

    public function update(Request $request, Carrera $carrera)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:carreras,nombre,' . $carrera->id,
            'codigo' => 'required|string|max:50|unique:carreras,codigo,' . $carrera->id,
            'descripcion' => 'nullable|string'
        ], [
            'nombre.required' => 'El nombre de la carrera es obligatorio',
            'nombre.unique' => 'Esta carrera ya existe',
            'codigo.required' => 'El código es obligatorio',
            'codigo.unique' => 'Este código ya está registrado'
        ]);

        $carrera->update($validated);

        return redirect()->route('carreras.index')
                        ->with('success', 'Carrera actualizada exitosamente');
    }

    public function destroy(Carrera $carrera)
    {
        if ($carrera->estudiantes()->count() > 0) {
            return redirect()->route('carreras.index')
                            ->with('error', 'No se puede eliminar: hay estudiantes asociados a esta carrera');
        }

        $carrera->delete();

        return redirect()->route('carreras.index')
                        ->with('success', 'Carrera eliminada exitosamente');
    }
}
