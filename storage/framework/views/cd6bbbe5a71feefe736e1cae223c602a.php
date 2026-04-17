<?php $__env->startSection('title', 'Carreras'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .stellar-card {
        background: rgba(10, 10, 12, 0.8);
        border: 1px solid rgba(234, 179, 8, 0.3);
        backdrop-filter: blur(10px);
    }
    .neon-text-gold {
        color: #eab308;
        text-shadow: 0 0 10px rgba(234, 179, 8, 0.3);
    }
    .btn-stellar {
        background: #eab308;
        color: black;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.7rem;
        padding: 10px 25px;
        transition: all 0.3s;
    }
    .btn-stellar:hover {
        background: white;
    }
    .table-header {
        background: rgba(255, 255, 255, 0.03);
        color: #eab308;
        font-size: 0.65rem;
        letter-spacing: 3px;
        text-transform: uppercase;
    }
</style>

<div class="max-w-7xl mx-auto p-6">
    <header class="stellar-card p-10 mb-8 border-l-4 border-l-amber-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-cyan-400 text-[10px] tracking-[0.5em] font-bold uppercase mb-2">Cluster Matrix // Specialization Sectors</p>
                <h1 class="text-4xl font-black text-white uppercase tracking-widest">
                    ACADEMY <span class="neon-text-gold">SECTORS</span>
                </h1>
            </div>
            <a href="<?php echo e(route('carreras.create')); ?>" class="btn-stellar">
                Deploy New Sector
            </a>
        </div>
    </header>

    <div class="stellar-card overflow-hidden">
        <table class="w-full text-left">
            <thead class="table-header">
                <tr>
                    <th class="p-5">ID</th>
                    <th class="p-5">Sector Name</th>
                    <th class="p-5">Node Code</th>
                    <th class="p-5 text-center">Active Subjects</th>
                    <th class="p-5 text-right">Protocols</th>
                </tr>
            </thead>
            <tbody class="text-slate-300">
                <?php $__empty_1 = true; $__currentLoopData = $carreras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $carrera): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b border-white/5 hover:bg-white/5 transition">
                        <td class="p-5 font-mono text-xs text-amber-500/50">#<?php echo e($carrera->id); ?></td>
                        <td class="p-5">
                            <div class="font-bold text-white tracking-widest uppercase text-sm"><?php echo e($carrera->nombre); ?></div>
                        </td>
                        <td class="p-5 font-mono text-cyan-400 text-xs tracking-widest"><?php echo e($carrera->codigo); ?></td>
                        <td class="p-5 text-center">
                            <span class="px-3 py-1 bg-white/5 border border-white/10 font-mono text-xs">
                                <?php echo e($carrera->estudiantes()->count()); ?>

                            </span>
                        </td>
                        <td class="p-5">
                            <div class="flex justify-end gap-6">
                                <a href="<?php echo e(route('carreras.edit', $carrera)); ?>" class="text-amber-500 hover:text-white transition text-[10px] font-black uppercase tracking-widest">
                                    Modify
                                </a>
                                <form action="<?php echo e(route('carreras.destroy', $carrera)); ?>" method="POST" onsubmit="return confirm('Purge sector from matrix?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" 
                                            class="text-red-500 hover:text-white transition text-[10px] font-black uppercase tracking-widest <?php if($carrera->estudiantes()->count() > 0): ?> opacity-20 cursor-not-allowed <?php endif; ?>" 
                                            <?php if($carrera->estudiantes()->count() > 0): ?> disabled <?php endif; ?>>
                                        Purge
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="p-20 text-center text-slate-500 italic tracking-[0.3em] uppercase text-xs">
                            No active sectors detected. <a href="<?php echo e(route('carreras.create')); ?>" class="text-amber-500 underline">Initialize Cluster</a>.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\elchi\Documents\Actividades\6° semestre\Web\Unidad 3\CRUD de estudiantes\resources\views/carreras/index.blade.php ENDPATH**/ ?>