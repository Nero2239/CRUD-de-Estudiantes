@extends('layout.app')

@section('title', 'Detalles del Estudiante')

@section('content')
<style>
    .hud-box {
        background: rgba(0, 0, 0, 0.7);
        border: 1px solid #00D1FF;
        position: relative;
        overflow: hidden;
    }
    .hud-box::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 40px; height: 40px;
        background: linear-gradient(45deg, transparent 50%, #00D1FF 50%);
    }
    .data-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: #00D1FF;
        font-weight: 800;
    }
    .data-value {
        font-size: 1.5rem;
        color: #fff;
        font-weight: 200;
        letter-spacing: 1px;
    }

    .animate-spin-slow {
        animation: spin 8s linear infinite;
    }

    @keyframes spin {
        100% {
            transform: rotate(360deg);
        }
    }
</style>

<div class="max-w-6xl mx-auto p-10">
    <div class="flex justify-between items-center mb-10">
        <div class="flex items-center gap-6">
            <div class="w-20 h-20 rounded-full border-4 border-yellow-500 border-t-transparent animate-spin-slow"></div>
            <div>
                <h1 class="text-5xl font-thin text-white tracking-tighter uppercase">Subject <span class="font-black text-yellow-500">Profile</span></h1>
                <p class="text-cyan-400 font-mono text-xs mt-2">LINK_ID: {{ $estudiante->id }} // SECTOR: {{ $estudiante->carrera->codigo ?? 'UNKNOWN' }}</p>
            </div>
        </div>
        <a href="{{ route('estudiantes.index') }}" class="text-white hover:text-yellow-500 transition font-black tracking-widest text-sm">
            [ RETORNAR ]
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="hud-box p-8">
                <div class="mb-8">
                    <div class="data-label mb-2">Nombre de Registro</div>
                    <div class="data-value text-3xl font-bold">{{ $estudiante->nombre }}</div>
                </div>
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <div class="data-label mb-2">Frecuencia de Contacto</div>
                        <div class="data-value text-lg">{{ $estudiante->correo }}</div>
                    </div>
                    <div>
                        <div class="data-label mb-2">Asignación Académica</div>
                        <div class="data-value text-lg">{{ $estudiante->carrera->nombre ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            @if ($estudiante->carrera && $estudiante->carrera->descripcion)
            <div class="hud-box p-8 border-yellow-500/50">
                <div class="data-label mb-4 text-yellow-500">Misión de Carrera / Descripción</div>
                <p class="text-slate-300 leading-relaxed italic">{{ $estudiante->carrera->descripcion }}</p>
            </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="hud-box p-6 border-red-500/30">
                <div class="data-label text-red-500 mb-4">Estado del Sistema</div>
                <div class="space-y-4 font-mono text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">CREADO:</span>
                        <span class="text-white">{{ $estudiante->created_at->format('Y.m.d / H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">ULT_MOD:</span>
                        <span class="text-white">{{ $estudiante->updated_at->format('Y.m.d / H:i') }}</span>
                    </div>
                </div>
                <div class="mt-10 flex flex-col gap-3">
                    <a href="{{ route('estudiantes.edit', $estudiante) }}" class="bg-white text-black text-center py-3 font-black text-xs uppercase hover:bg-yellow-500 transition">
                        Editar Expediente
                    </a>
                    <form action="{{ route('estudiantes.destroy', $estudiante) }}" method="POST" onsubmit="return confirm('¿ELIMINAR DEFINITIVAMENTE?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full border border-red-500 text-red-500 py-3 font-black text-xs uppercase hover:bg-red-500 hover:text-white transition">
                            Purgar Datos
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
