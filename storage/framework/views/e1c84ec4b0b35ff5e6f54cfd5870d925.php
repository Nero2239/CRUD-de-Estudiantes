

<?php $__env->startSection('title', 'Editar Carrera'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">✏️ Editar Carrera</h1>
    <p class="text-gray-600 mb-8">Actualiza los datos de la carrera <?php echo e($carrera->nombre); ?></p>

    <div class="max-w-2xl">
        <form method="POST" action="<?php echo e(route('carreras.update', $carrera)); ?>" class="bg-gray-50 p-8 rounded-lg">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-6">
                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nombre de la Carrera <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="nombre" 
                       id="nombre" 
                       value="<?php echo e(old('nombre', $carrera->nombre)); ?>"
                       class="form-input w-full <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="error-message"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-6">
                <label for="codigo" class="block text-sm font-semibold text-gray-700 mb-2">
                    Código de Carrera <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="codigo" 
                       id="codigo" 
                       value="<?php echo e(old('codigo', $carrera->codigo)); ?>"
                       class="form-input w-full <?php $__errorArgs = ['codigo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['codigo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="error-message"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-6">
                <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">
                    Descripción
                </label>
                <textarea name="descripcion" 
                          id="descripcion"
                          rows="4"
                          class="form-input w-full <?php $__errorArgs = ['descripcion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('descripcion', $carrera->descripcion)); ?></textarea>
                <?php $__errorArgs = ['descripcion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="error-message"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="bg-blue-50 p-4 rounded-lg mb-6 text-sm text-blue-700">
                <p>📚 Estudiantes en esta carrera: <strong><?php echo e($carrera->estudiantes()->count()); ?></strong></p>
                <p>📅 Creado: <?php echo e($carrera->created_at->format('d/m/Y H:i')); ?></p>
                <p>📝 Actualizado: <?php echo e($carrera->updated_at->format('d/m/Y H:i')); ?></p>
            </div>

            <div class="flex space-x-4">
                <button type="submit" 
                        class="btn-primary text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90 transition">
                    💾 Guardar Cambios
                </button>
                <a href="<?php echo e(route('carreras.index')); ?>" 
                   class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-400 transition">
                    ❌ Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\elchi\Documents\Actividades\6° semestre\Web\Unidad 3\CRUD de estudiantes\resources\views/carreras/edit.blade.php ENDPATH**/ ?>