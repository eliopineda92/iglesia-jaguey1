<?php $__env->startSection('title', 'Reportes Mensuales'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">📑 Reportes</h1>
</div>

<!-- Selector de Mes y Año -->
<div class="bg-white p-6 rounded-lg shadow-md mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Mes</label>
            <select name="mes" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">Todos los meses</option>
                <?php for($i = 1; $i <= 12; $i++): ?>
                    <option value="<?php echo e($i); ?>" <?php echo e($mes == $i ? 'selected' : ''); ?>>
                        <?php echo e(\Carbon\Carbon::createFromDate(2024, $i, 1)->format('F')); ?>

                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Año</label>
            <select name="anio" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">Todos los años</option>
                <?php for($i = 2024; $i <= 2030; $i++): ?>
                    <option value="<?php echo e($i); ?>" <?php echo e($anio == $i ? 'selected' : ''); ?>><?php echo e($i); ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="flex items-end">
            <button type="submit" class="w-full px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Filtrar
            </button>
        </div>

        <div class="flex items-end">
            <a href="<?php echo e(route('reportes.mensual')); ?>" class="w-full px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 font-medium text-center">
                Limpiar
            </a>
        </div>
    </form>
</div>

<!-- Resumen General -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Ingresos -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-600">
        <h3 class="text-sm font-medium text-gray-500 mb-2">📥 Ingresos</h3>
        <p class="text-3xl font-bold text-green-600">$<?php echo e(number_format($ingresos, 2)); ?></p>
    </div>

    <!-- Gastos -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-600">
        <h3 class="text-sm font-medium text-gray-500 mb-2">📤 Gastos</h3>
        <p class="text-3xl font-bold text-red-600">$<?php echo e(number_format($gastos, 2)); ?></p>
    </div>

    <!-- Ofrendas -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-600">
        <h3 class="text-sm font-medium text-gray-500 mb-2">🙏 Ofrendas</h3>
        <p class="text-3xl font-bold text-purple-600">$<?php echo e(number_format($ofrendas, 2)); ?></p>
    </div>

    <!-- Balance -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-600">
        <h3 class="text-sm font-medium text-gray-500 mb-2">💰 Balance</h3>
        <p class="text-3xl font-bold <?php echo e($balance >= 0 ? 'text-blue-600' : 'text-red-600'); ?>">
            $<?php echo e(number_format($balance, 2)); ?>

        </p>
    </div>
</div>

<!-- Opciones de Reportes -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
    <!-- Reporte Contabilidad -->
    <a href="<?php echo e(route('reportes.mensual.pdf', ['mes' => $mes, 'anio' => $anio])); ?>" 
       target="_blank"
       style="background-color: #3b82f6;"
       class="hover:opacity-90 text-white rounded-lg shadow-md p-6 text-center transition duration-200">
        <div class="text-4xl mb-3">📊</div>
        <h3 class="font-bold mb-2 text-lg">Contabilidad</h3>
        <p class="text-sm">Reporte contable</p>
    </a>

    <!-- Reporte Ingresos -->
    <a href="<?php echo e(route('reportes.ingresos', ['mes' => $mes, 'anio' => $anio])); ?>" 
       target="_blank"
       style="background-color: #22c55e;"
       class="hover:opacity-90 text-white rounded-lg shadow-md p-6 text-center transition duration-200">
        <div class="text-4xl mb-3">📥</div>
        <h3 class="font-bold mb-2 text-lg">Ingresos</h3>
        <p class="text-sm">Detalle ingresos</p>
    </a>

    <!-- Reporte Gastos -->
    <a href="<?php echo e(route('reportes.gastos', ['mes' => $mes, 'anio' => $anio])); ?>" 
       target="_blank"
       style="background-color: #ef4444;"
       class="hover:opacity-90 text-white rounded-lg shadow-md p-6 text-center transition duration-200">
        <div class="text-4xl mb-3">📤</div>
        <h3 class="font-bold mb-2 text-lg">Gastos</h3>
        <p class="text-sm">Detalle gastos</p>
    </a>

    <!-- Reporte Ofrendas -->
    <a href="<?php echo e(route('reportes.ofrendas', ['mes' => $mes, 'anio' => $anio])); ?>" 
       target="_blank"
       style="background-color: #a855f7;"
       class="hover:opacity-90 text-white rounded-lg shadow-md p-6 text-center transition duration-200">
        <div class="text-4xl mb-3">🙏</div>
        <h3 class="font-bold mb-2 text-lg">Ofrendas</h3>
        <p class="text-sm">Detalle ofrendas</p>
    </a>

    <!-- Reporte Diezmos -->
    <a href="<?php echo e(route('reportes.diezmos', ['mes' => $mes, 'anio' => $anio])); ?>" 
       target="_blank"
       style="background-color: #4f46e5;"
       class="hover:opacity-90 text-white rounded-lg shadow-md p-6 text-center transition duration-200">
        <div class="text-4xl mb-3">💰</div>
        <h3 class="font-bold mb-2 text-lg">Diezmos</h3>
        <p class="text-sm">Detalle diezmos</p>
    </a>
</div>

<div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
    <p class="text-sm text-blue-800">
        <strong>💡 Tip:</strong> 
        <br/>• Selecciona "Todos los meses" o "Todos los años" para ver datos consolidados
        <br/>• Haz clic en cualquier reporte para abrirlo en una nueva pestaña e imprimirlo
    </p>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/reportes/mensual.blade.php ENDPATH**/ ?>