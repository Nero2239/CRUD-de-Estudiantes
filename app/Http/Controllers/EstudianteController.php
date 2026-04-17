<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Carrera;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::with('carrera')->paginate(10);
        return view('estudiantes.index', compact('estudiantes'));
    }

    public function create()
    {
        $carreras = Carrera::all();
        return view('estudiantes.create', compact('carreras'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:estudiantes',
            'carrera_id' => 'required|exists:carreras,id',
            'semestre' => 'required|integer|min:1|max:10'
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'correo.required' => 'El correo es obligatorio',
            'correo.email' => 'El correo debe tener un formato válido',
            'correo.unique' => 'Este correo ya está registrado',
            'carrera_id.required' => 'Debe seleccionar una carrera',
            'carrera_id.exists' => 'La carrera seleccionada no existe',
            'semestre.required' => 'El semestre es obligatorio',
            'semestre.integer' => 'El semestre debe ser un número'
        ]);

        Estudiante::create($validated);

        return redirect()->route('estudiantes.index')
                        ->with('success', 'Estudiante registrado exitosamente');
    }

    public function edit(Estudiante $estudiante)
    {
        $carreras = Carrera::all();
        return view('estudiantes.edit', compact('estudiante', 'carreras'));
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:estudiantes,correo,' . $estudiante->id,
            'carrera_id' => 'required|exists:carreras,id',
            'semestre' => 'required|integer|min:1|max:10'
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'correo.required' => 'El correo es obligatorio',
            'correo.email' => 'El correo debe tener un formato válido',
            'correo.unique' => 'Este correo ya está registrado',
            'carrera_id.required' => 'Debe seleccionar una carrera',
            'carrera_id.exists' => 'La carrera seleccionada no existe',
            'semestre.required' => 'El semestre es obligatorio',
            'semestre.integer' => 'El semestre debe ser un número'
        ]);

        $estudiante->update($validated);

        return redirect()->route('estudiantes.index')
                        ->with('success', 'Estudiante actualizado exitosamente');
    }

    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();

        return redirect()->route('estudiantes.index')
                        ->with('success', 'Estudiante eliminado exitosamente');
    }

    public function show(Estudiante $estudiante)
    {
        return view('estudiantes.show', compact('estudiante'));
    }
}
