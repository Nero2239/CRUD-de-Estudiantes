@extends('layout.app')

@section('title', 'Crear Carrera')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="panel">
        <div class="mb-10">
            <h1 class="panel-title text-white">Desplegar Nueva Carrera</h1>
            <p class="panel-subtitle">Registra una nueva carrera en la matriz académica.</p>
        </div>

        <form method="POST" action="{{ route('carreras.store') }}">
            @csrf

            <div class="grid gap-8">
                <div>
                    <label for="nombre" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Nombre de carrera</label>
                    <input type="text"
                           name="nombre"
                           id="nombre"
                           value="{{ old('nombre') }}"
                           class="form-control @error('nombre') border-red-400 @enderror"
                           placeholder="Ingeniería en Sistemas">
                    @error('nombre')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="codigo" class="block text-xs uppercase tracking-[0.35em] text-cyan-300 mb-3">Código de carrera</label>
                    <input type="text"
                           name="codigo"
                           id="codigo"
                           value="{{ old('codigo') }}"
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
                              rows="5"
                              class="form-control @error('descripcion') border-red-400 @enderror"
                              placeholder="Descripción del sector académico.">{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-4 mt-8">
                <button type="submit" class="btn-primary w-full md:w-auto">Guardar carrera</button>
                <a href="{{ route('carreras.index') }}" class="btn-secondary w-full md:w-auto">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection