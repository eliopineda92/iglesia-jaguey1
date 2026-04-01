<?php $__env->startSection('title', 'Ingresos'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Ingresos</h1>
    <a href="<?php echo e(route('ingresos.create')); ?>" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
        + Nuevo Ingreso
    </a>
</div>

<div class="bg-white p-6 rounded-lg shadow-md mb-6">
    <form method="GET" class="flex gap-4">
        <select name="mes" class="px-4 py-2 border rounded">
            <option value="">Todos los meses</option>
            <?php for($i = 1; $i <= 12; $i++): ?>
                <option value="<?php echo e($i); ?>" <?php echo e(isset($filtros['mes']) && $filtros['mes'] == $i ? 'selected' : ''); ?>>
                    <?php echo e(\Carbon\Carbon::createFromDate(2024, $i, 1)->format('F')); ?>

                </option>
            <?php endfor; ?>
        </select>

        <select name="anio" class="px-4 py-2 border rounded">
            <option value="">Todos los años</option>
            <?php for($i = 2024; $i <= 2030; $i++): ?>
                <option value="<?php echo e($i); ?>" <?php echo e(isset($filtros['anio']) && $filtros['anio'] == $i ? 'selected' : ''); ?>><?php echo e($i); ?></option>
            <?php endfor; ?>
        </select>

        <select name="tipo" class="px-4 py-2 border rounded">
            <option value="">Todos los tipos</option>
            <option value="diezmo" <?php echo e(isset($filtros['tipo']) && $filtros['tipo'] == 'diezmo' ? 'selected' : ''); ?>>Diezmo</option>
            <option value="ofrenda" <?php echo e(isset($filtros['tipo']) && $filtros['tipo'] == 'ofrenda' ? 'selected' : ''); ?>>Ofrenda</option>
            <option value="vianda" <?php echo e(isset($filtros['tipo']) && $filtros['tipo'] == 'vianda' ? 'selected' : ''); ?>>Vianda</option>
            <option value="otro" <?php echo e(isset($filtros['tipo']) && $filtros['tipo'] == 'otro' ? 'selected' : ''); ?>>Otro</option>
        </select>

        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Filtrar
        </button>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-bold">Fecha</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Descripción</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Tipo</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Monto</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Departamento</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $ingresos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingreso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3"><?php echo e($ingreso->fecha->format('d/m/Y')); ?></td>
                    <td class="px-6 py-3"><?php echo e($ingreso->descripcion); ?></td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">
                            <?php echo e(ucfirst(str_replace('_', ' ', $ingreso->tipo))); ?>

                        </span>
                    </td>
                    <td class="px-6 py-3 font-bold text-green-600">$<?php echo e(number_format($ingreso->monto, 2)); ?></td>
                    <td class="px-6 py-3"><?php echo e($ingreso->departamento->nombre ?? '-'); ?></td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="<?php echo e(route('ingresos.edit', $ingreso)); ?>" class="text-blue-600 hover:text-blue-800">Editar</a>
                        <form method="POST" action="<?php echo e(route('ingresos.destroy', $ingreso)); ?>" class="inline" onsubmit="return confirm('¿Eliminar este ingreso?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-600 hover:text-red-800">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-6 py-3 text-center text-gray-500">No hay ingresos registrados</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-6">
    <?php echo e($ingresos->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/ingresos/index.blade.php ENDPATH**/ ?>