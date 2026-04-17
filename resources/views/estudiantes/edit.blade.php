@extends('layout.app')

@section('title', 'Editar Estudiante')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="panel">
        <div class="mb-10">
            <h1 class="panel-title text-white">Modificar Registro</h1>
            <p class="panel-subtitle">Subject: {{ $estudiante->nombre }}</p>
        </div>

        <form method="POST" action="{{ route('estudiantes.update', $estudiante) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-8">
                <div>
                    <label for="nombre" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Nombre completo</label>
                    <input type="text"
                           name="nombre"
                           id="nombre"
                           value="{{ old('nombre', $estudiante->nombre) }}"
                           class="form-control">
                    @error('nombre')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="correo" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Correo electrónico</label>
                    <input type="email"
                           name="correo"
                           id="correo"
                           value="{{ old('correo', $estudiante->correo) }}"
                           class="form-control @error('correo') border-red-400 @enderror">
                    @error('correo')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="carrera_id" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Carrera</label>
                    <select name="carrera_id"
                            id="carrera_id"
                            class="form-control @error('carrera_id') border-red-400 @enderror">
                        @foreach ($carreras as $carrera)
                            <option value="{{ $carrera->id }}" @selected(old('carrera_id', $estudiante->carrera_id) == $carrera->id)>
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
                           value="{{ old('semestre', $estudiante->semestre) }}"
                           min="1"
                           max="10"
                           class="form-control @error('semestre') border-red-400 @enderror">
                    @error('semestre')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="info-box">
                <div class="text-xs uppercase tracking-[0.4em] text-cyan-300 mb-2">Metadatos de registro</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="font-semibold text-slate-200">Creado</div>
                        <div class="text-slate-400">{{ $estudiante->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div>
                        <div class="font-semibold text-slate-200">Actualizado</div>
                        <div class="text-slate-400">{{ $estudiante->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-4 mt-8">
                <button type="submit" class="btn-primary w-full md:w-auto">Guardar cambios</button>
                <a href="{{ route('estudiantes.index') }}" class="btn-secondary w-full md:w-auto">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
