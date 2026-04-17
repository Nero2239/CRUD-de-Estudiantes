@extends('layout.app')

@section('title', 'Crear Estudiante')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="panel">
        <div class="mb-10">
            <h1 class="panel-title text-white">Registro de Estudiante</h1>
            <p class="panel-subtitle">Agrega un nuevo sujeto al sistema académico.</p>
        </div>

        <form method="POST" action="{{ route('estudiantes.store') }}">
            @csrf

            <div class="grid gap-8">
                <div>
                    <label for="nombre" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Nombre</label>
                    <input type="text"
                           name="nombre"
                           id="nombre"
                           value="{{ old('nombre') }}"
                           class="form-control @error('nombre') border-red-400 @enderror"
                           placeholder="Ej. Ana Pérez">
                    @error('nombre')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="correo" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Correo</label>
                    <input type="email"
                           name="correo"
                           id="correo"
                           value="{{ old('correo') }}"
                           class="form-control @error('correo') border-red-400 @enderror"
                           placeholder="ejemplo@dominio.com">
                    @error('correo')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="carrera_id" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Carrera</label>
                    <select name="carrera_id"
                            id="carrera_id"
                            class="form-control @error('carrera_id') border-red-400 @enderror">
                        <option value="">Selecciona una carrera</option>
                        @foreach ($carreras as $carrera)
                            <option value="{{ $carrera->id }}" @selected(old('carrera_id') == $carrera->id)>
                                {{ $carrera->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('carrera_id')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="semestre" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Semestre</label>
                    <input type="number"
                           name="semestre"
                           id="semestre"
                           min="1"
                           max="10"
                           value="{{ old('semestre', 1) }}"
                           class="form-control @error('semestre') border-red-400 @enderror">
                    @error('semestre')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-4 mt-8">
                <button type="submit" class="btn-primary w-full md:w-auto">Guardar estudiante</button>
                <a href="{{ route('estudiantes.index') }}" class="btn-secondary w-full md:w-auto">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection