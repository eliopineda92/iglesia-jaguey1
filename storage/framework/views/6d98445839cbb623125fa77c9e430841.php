<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Nuevo Movimiento</h1>

                <?php if($errors->any()): ?>
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <strong>Error:</strong>
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('movimientos.store')); ?>" method="POST" id="movimientoForm">
                    <?php echo csrf_field(); ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <div>
                            <label for="fecha" class="block text-sm font-medium text-gray-700 mb-1">Fecha *</label>
                            <input type="date" name="fecha" id="fecha" class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                                   value="<?php echo e(old('fecha', now()->format('Y-m-d'))); ?>" required>
                        </div>

                        
                        <div>
                            <label for="departamento" class="block text-sm font-medium text-gray-700 mb-1">Departamento *</label>
                            <select name="departamento" id="departamento" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                                <option value="">-- Seleccionar --</option>
                                <?php $__currentLoopData = $departamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($dept); ?>" <?php echo e(old('departamento') == $dept ? 'selected' : ''); ?>><?php echo e($dept); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <div>
                            <label for="tipo" class="block text-sm font-medium text-gray-700 mb-1">Tipo *</label>
                            <select name="tipo" id="tipo" class="w-full px-3 py-2 border border-gray-300 rounded-md" required onchange="actualizarCategorias()">
                                <option value="">-- Seleccionar --</option>
                                <option value="Ingreso" <?php echo e(old('tipo') == 'Ingreso' ? 'selected' : ''); ?>>Ingreso</option>
                                <option value="Egreso" <?php echo e(old('tipo') == 'Egreso' ? 'selected' : ''); ?>>Egreso</option>
                            </select>
                        </div>

                        
                        <div>
                            <label for="categoria" class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                            <select name="categoria" id="categoria" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                                <option value="">-- Seleccionar tipo primero --</option>
                            </select>
                        </div>
                    </div>

                    
                    <div class="mb-6">
                        <label for="detalle" class="block text-sm font-medium text-gray-700 mb-1">Detalle *</label>
                        <input type="text" name="detalle" id="detalle" class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                               placeholder="Ej: OFRENDA DE HNO. JUAN MONRROY" value="<?php echo e(old('detalle')); ?>" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <div>
                            <label for="debe" class="block text-sm font-medium text-gray-700 mb-1">Entrada (Debe) $</label>
                            <input type="number" name="debe" id="debe" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                                   value="<?php echo e(old('debe', 0)); ?>">
                            <small class="text-gray-500">Dinero que entra</small>
                        </div>

                        
                        <div>
                            <label for="haber" class="block text-sm font-medium text-gray-700 mb-1">Salida (Haber) $</label>
                            <input type="number" name="haber" id="haber" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                                   value="<?php echo e(old('haber', 0)); ?>">
                            <small class="text-gray-500">Dinero que sale</small>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="<?php echo e(route('movimientos.index')); ?>" class="text-gray-600 hover:text-gray-800">← Volver</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            Guardar Movimiento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Categorías según tipo
    const categoriasIngreso = <?php echo json_encode($categoriasIngreso); ?>;
    const categoriasEgreso = <?php echo json_encode($categoriasEgreso); ?>;

    function actualizarCategorias() {
        const tipo = document.getElementById('tipo').value;
        const categoriaSelect = document.getElementById('categoria');
        const debeInput = document.getElementById('debe');
        const haberInput = document.getElementById('haber');
        
        // Limpiar opciones previas
        categoriaSelect.innerHTML = '';
        
        let opciones = [];
        if (tipo === 'Ingreso') {
            opciones = categoriasIngreso;
            // Bloquear Haber, desbloquear Debe
            debeInput.disabled = false;
            haberInput.disabled = true;
            haberInput.value = 0;
        } else if (tipo === 'Egreso') {
            opciones = categoriasEgreso;
            // Bloquear Debe, desbloquear Haber
            debeInput.disabled = true;
            debeInput.value = 0;
            haberInput.disabled = false;
        } else {
            categoriaSelect.innerHTML = '<option value="">-- Seleccionar tipo primero --</option>';
            debeInput.disabled = false;
            haberInput.disabled = false;
            return;
        }
        
        // Agregar opciones
        categoriaSelect.innerHTML = '<option value="">-- Seleccionar --</option>';
        opciones.forEach(opcion => {
            const opt = document.createElement('option');
            opt.value = opcion;
            opt.textContent = opcion;
            categoriaSelect.appendChild(opt);
        });
    }

    // Ejecutar al cargar la página si hay un tipo seleccionado
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('tipo').value) {
            actualizarCategorias();
        }
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/movimientos/create.blade.php ENDPATH**/ ?>