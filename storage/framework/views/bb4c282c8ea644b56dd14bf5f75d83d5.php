

<?php $__env->startSection('title', 'Detalles del Estudiante'); ?>

<?php $__env->startSection('content'); ?>
<div style="padding: 32px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px;">
        <div>
            <h1 style="font-size: 2.5rem; font-weight: 900; color: #ffff00; text-shadow: 0 0 20px #ffff00; letter-spacing: 3px; text-transform: uppercase;">👁️ PERFIL DEL ESTUDIANTE</h1>
            <p style="color: #ffff00; margin-top: 12px; text-shadow: 0 0 10px #ffff00; letter-spacing: 2px; font-weight: 700; text-transform: uppercase;">[ INFORMACIÓN ACADÉMICA COMPLETA ]</p>
        </div>
        <a href="<?php echo e(route('estudiantes.index')); ?>" class="btn-danger" style="text-decoration: none; display: inline-block;">
            ← VOLVER
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- INFORMACIÓN PERSONAL -->
        <div style="background: rgba(255, 255, 0, 0.1); border-left: 5px solid #ffff00; padding: 24px; border: 3px solid #ffff00; box-shadow: 0 0 30px rgba(255, 255, 0, 0.2);">
            <h2 style="font-size: 1.3rem; font-weight: 900; color: #ffff00; margin-bottom: 20px; text-shadow: 0 0 15px #ffff00; text-transform: uppercase; letter-spacing: 2px;">📋 INFORMACIÓN PERSONAL</h2>

            <div style="margin-bottom: 20px;">
                <p style="font-size: 0.8rem; color: #ffaa00; text-shadow: 0 0 5px #ffaa00; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">ID del Estudiante</p>
                <p style="font-size: 1.1rem; font-weight: 900; color: #ffff00; text-shadow: 0 0 8px #ffff00;">#<?php echo e($estudiante->id); ?></p>
            </div>

            <div style="margin-bottom: 20px;">
                <p style="font-size: 0.8rem; color: #ffaa00; text-shadow: 0 0 5px #ffaa00; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Nombre Completo</p>
                <p style="font-size: 1.1rem; font-weight: 900; color: #ffff00; text-shadow: 0 0 8px #ffff00;"><?php echo e($estudiante->nombre); ?></p>
            </div>

            <div style="margin-bottom: 20px;">
                <p style="font-size: 0.8rem; color: #ffaa00; text-shadow: 0 0 5px #ffaa00; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Correo Electrónico</p>
                <p style="font-size: 1.1rem; font-weight: 900; color: #ffff00; text-shadow: 0 0 8px #ffff00;"><?php echo e($estudiante->correo); ?></p>
            </div>

            <div style="margin-bottom: 20px;">
                <p style="font-size: 0.8rem; color: #ffaa00; text-shadow: 0 0 5px #ffaa00; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Carrera</p>
                <p>
                    <span class="badge badge-primary"><?php echo e($estudiante->carrera->nombre ?? 'N/A'); ?></span>
                </p>
            </div>

            <div style="margin-bottom: 20px;">
                <p style="font-size: 0.8rem; color: #ffaa00; text-shadow: 0 0 5px #ffaa00; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Código de Carrera</p>
                <p style="font-size: 1.1rem; font-weight: 900; color: #ffff00; text-shadow: 0 0 8px #ffff00;"><?php echo e($estudiante->carrera->codigo ?? 'N/A'); ?></p>
            </div>

            <div style="margin-bottom: 20px;">
                <p style="font-size: 0.8rem; color: #ffaa00; text-shadow: 0 0 5px #ffaa00; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Semestre</p>
                <p>
                    <span class="badge badge-secondary">S<?php echo e($estudiante->semestre); ?></span>
                </p>
            </div>
        </div>

        <!-- INFORMACIÓN DEL SISTEMA -->
        <div style="background: rgba(255, 0, 85, 0.1); border-left: 5px solid #ff0055; padding: 24px; border: 3px solid #ff0055; box-shadow: 0 0 30px rgba(255, 0, 85, 0.2);">
            <h2 style="font-size: 1.3rem; font-weight: 900; color: #ff0055; margin-bottom: 20px; text-shadow: 0 0 15px #ff0055; text-transform: uppercase; letter-spacing: 2px;">⏱️ INFORMACIÓN DEL SISTEMA</h2>

            <div style="margin-bottom: 20px;">
                <p style="font-size: 0.8rem; color: #ff7799; text-shadow: 0 0 5px #ff0055; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Fecha de Creación</p>
                <p style="font-size: 1.1rem; font-weight: 900; color: #ff0055; text-shadow: 0 0 8px #ff0055;">
                    <?php echo e($estudiante->created_at->format('d/m/Y')); ?> - <?php echo e($estudiante->created_at->format('H:i')); ?>

                </p>
            </div>

            <div style="margin-bottom: 32px;">
                <p style="font-size: 0.8rem; color: #ff7799; text-shadow: 0 0 5px #ff0055; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Última Actualización</p>
                <p style="font-size: 1.1rem; font-weight: 900; color: #ff0055; text-shadow: 0 0 8px #ff0055;">
                    <?php echo e($estudiante->updated_at->format('d/m/Y')); ?> - <?php echo e($estudiante->updated_at->format('H:i')); ?>

                </p>
            </div>

            <div style="border-top: 3px solid #ff0055; padding-top: 20px;">
                <h3 style="font-weight: 900; color: #ff0055; margin-bottom: 16px; text-shadow: 0 0 10px #ff0055; text-transform: uppercase; letter-spacing: 2px;">⚡ ACCIONES</h3>
                <div style="display: flex; gap: 12px;">
                    <a href="<?php echo e(route('estudiantes.edit', $estudiante)); ?>" class="btn-primary" style="text-decoration: none; display: inline-block;">
                        ✏️ EDITAR
                    </a>
                    <form action="<?php echo e(route('estudiantes.destroy', $estudiante)); ?>" 
                          method="POST" 
                          style="display: inline;"
                          onsubmit="return confirm('⚠️ ¿ELIMINAR DEFINITIVAMENTE? [Y/N]');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-danger" style="text-decoration: none;">
                            🗑️ ELIMINAR
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if($estudiante->carrera && $estudiante->carrera->descripcion): ?>
        <div style="margin-top: 32px; background: rgba(255, 255, 0, 0.1); padding: 24px; border: 3px solid #ffff00; box-shadow: 0 0 30px rgba(255, 255, 0, 0.2);">
            <h3 style="font-weight: 900; color: #ffff00; margin-bottom: 16px; text-shadow: 0 0 15px #ffff00; text-transform: uppercase; letter-spacing: 2px;">📖 DESCRIPCIÓN DE CARRERA</h3>
            <p style="color: #ffff00; text-shadow: 0 0 5px #ffff00; line-height: 1.6; font-size: 1rem;"><?php echo e($estudiante->carrera->descripcion); ?></p>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\elchi\Documents\Actividades\6° semestre\Web\Unidad 3\CRUD de estudiantes\resources\views/estudiantes/show.blade.php ENDPATH**/ ?>