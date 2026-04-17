@extends('layout.app')

@section('title', 'Editar Carrera')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="panel">
        <div class="mb-10">
            <h1 class="panel-title text-white">Editar Carrera</h1>
            <p class="panel-subtitle">Node ID: {{ $carrera->codigo }}</p>
        </div>

        <form method="POST" action="{{ route('carreras.update', $carrera) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-8">
                <div>
                    <label for="nombre" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Nombre de la carrera</label>
                    <input type="text"
                           name="nombre"
                           id="nombre"
                           value="{{ old('nombre', $carrera->nombre) }}"
                           class="form-control @error('nombre') border-red-400 @enderror"
                           placeholder="Ej. Ingeniería en Sistemas">
                    @error('nombre')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="codigo" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Código de la carrera</label>
                    <input type="text"
                           name="codigo"
                           id="codigo"
                           value="{{ old('codigo', $carrera->codigo) }}"
                           class="form-control @error('codigo') border-red-400 @enderror"
                           placeholder="IS01">
                    @error('codigo')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="descripcion" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Descripción</label>
                    <textarea name="descripcion"
                              id="descripcion"
                              rows="4"
                              class="form-control">{{ old('descripcion', $carrera->descripcion) }}</textarea>
                </div>
            </div>

            <div class="info-box mt-8">
                <div class="text-xs uppercase tracking-[0.4em] text-cyan-300 mb-2">Información del sector</div>
                <p class="text-slate-300">Asignaciones activas: {{ $carrera->estudiantes()->count() }}</p>
                <p class="text-slate-300">Creado: {{ $carrera->created_at->format('Y.m.d') }}</p>
            </div>

            <div class="flex flex-col md:flex-row gap-4 mt-8">
                <button type="submit" class="btn-primary w-full md:w-auto">Actualizar carrera</button>
                <a href="{{ route('carreras.index') }}" class="btn-secondary w-full md:w-auto">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
