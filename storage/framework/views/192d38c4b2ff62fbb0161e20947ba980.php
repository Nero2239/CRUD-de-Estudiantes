<?php $__env->startSection('title', 'Estudiantes'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .stellar-card {
        background: rgba(10, 10, 12, 0.8);
        border: 1px solid rgba(230, 179, 37, 0.3);
        backdrop-filter: blur(10px);
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.5), inset 0 0 15px rgba(230, 179, 37, 0.1);
        border-radius: 2px;
    }
    .stellar-border-accent {
        border-left: 4px solid #E6B325;
    }
    .neon-text-gold {
        color: #E6B325;
        text-shadow: 0 0 10px rgba(230, 179, 37, 0.5);
    }
    .neon-text-cyan {
        color: #00D1FF;
        text-shadow: 0 0 10px rgba(0, 209, 255, 0.5);
    }
    .btn-stellar {
        background: linear-gradient(135deg, #E6B325 0%, #B88A1D 100%);
        color: black;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
        border: none;
        clip-path: polygon(10% 0, 100% 0, 90% 100%, 0% 100%);
        padding: 10px 25px;
    }
    .btn-stellar:hover {
        transform: scale(1.05);
        box-shadow: 0 0 15px #E6B325;
    }
    .stellar-table thead {
        background: rgba(230, 179, 37, 0.1);
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.75rem;
        color: #E6B325;
    }
</style>

<div class="max-w-7xl mx-auto p-6">
    <header class="stellar-card p-8 mb-8 stellar-border-accent">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-cyan-400 text-xs tracking-[0.3em] font-bold uppercase mb-2">Mother Sphere Archive // Access Granted</p>
                <h1 class="text-4xl font-black text-white uppercase tracking-tighter">
                    Registro de <span class="neon-text-gold">Estudiantes</span>
                </h1>
            </div>
            <div class="text-right">
                <div class="text-xs text-slate-500 uppercase tracking-widest mb-1">Total Expedientes</div>
                <div class="text-3xl font-mono neon-text-cyan"><?php echo e($estudiantes->count()); ?></div>
            </div>
        </div>
        <div class="mt-6">
            <a href="<?php echo e(route('estudiantes.create')); ?>" class="btn-stellar inline-block">
                + Vincular Nuevo Sujeto
            </a>
        </div>
    </header>

    <section class="stellar-card overflow-hidden">
        <div class="p-6 border-b border-white/10 flex justify-between items-center bg-white/5">
            <h2 class="neon-text-cyan font-bold uppercase tracking-widest text-sm">Terminal de Datos</h2>
            <div class="flex gap-2">
                <div class="h-2 w-2 bg-yellow-500 rounded-full animate-pulse"></div>
                <div class="h-2 w-2 bg-yellow-500 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                <div class="h-2 w-2 bg-yellow-500 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
            </div>
        </div>

        <?php if($estudiantes->count() > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full stellar-table text-left">
                    <thead>
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Identidad</th>
                            <th class="p-4">Enlace Red</th>
                            <th class="p-4">Especialización</th>
                            <th class="p-4">Ciclo</th>
                            <th class="p-4 text-center">Protocolos</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-300">
                        <?php $__empty_1 = true; $__currentLoopData = $estudiantes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $estudiante): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-white/5 hover:bg-white/5 transition">
                                <td class="p-4 font-mono text-xs text-yellow-500/50">#<?php echo e($estudiante->id); ?></td>
                                <td class="p-4">
                                    <div class="font-bold text-white tracking-wide"><?php echo e($estudiante->nombre); ?></div>
                                </td>
                                <td class="p-4 text-sm font-mono"><?php echo e($estudiante->correo); ?></td>
                                <td class="p-4">
                                    <span class="px-2 py-1 bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 text-[10px] uppercase font-bold">
                                        <?php echo e($estudiante->carrera->nombre ?? 'N/A'); ?>

                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-12 h-1 bg-slate-700">
                                            <div class="bg-yellow-500 h-full" style="width: <?php echo e($estudiante->semestre * 10); ?>%"></div>
                                        </div>
                                        <span class="text-xs font-bold">S<?php echo e($estudiante->semestre); ?></span>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <div class="flex justify-center gap-3">
                                        <a href="<?php echo e(route('estudiantes.show', $estudiante)); ?>" class="text-cyan-400 hover:text-white transition text-xs font-bold uppercase tracking-tighter">
                                            Ver
                                        </a>
                                        <a href="<?php echo e(route('estudiantes.edit', $estudiante)); ?>" class="text-yellow-500 hover:text-white transition text-xs font-bold uppercase tracking-tighter">
                                            Editar
                                        </a>
                                        <form action="<?php echo e(route('estudiantes.destroy', $estudiante)); ?>" method="POST" onsubmit="return confirm('¿Eliminar registro del estudiante?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-red-500 hover:text-white transition text-xs font-bold uppercase tracking-tighter">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="p-10 text-center text-slate-500 italic">
                                    <div>
                                        No hay transmisiones de datos activas. <a href="<?php echo e(route('estudiantes.create')); ?>" class="text-yellow-500 underline">Iniciar secuencia</a>.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                <?php echo e($estudiantes->links()); ?>

            </div>
        <?php else: ?>
            <div class="re-empty">
                No hay estudiantes registrados. <a href="<?php echo e(route('estudiantes.create')); ?>" class="underline">Crear el primero</a>.
            </div>
        <?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\elchi\Documents\Actividades\6° semestre\Web\Unidad 3\CRUD de estudiantes\resources\views/estudiantes/index.blade.php ENDPATH**/ ?>