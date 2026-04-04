<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📊 Dashboard Contable
            </h2>
            <a href="<?php echo e(route('movimientos.index')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Ver Movimientos
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            
            <div class="mb-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="flex gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mes</label>
                        <select name="mes" class="px-3 py-2 border border-gray-300 rounded-md">
                            <?php $meses_nombres = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']; ?>
                            <?php for($i = 1; $i <= 12; $i++): ?>
                                <option value="<?php echo e($i); ?>" <?php echo e($mes == $i ? 'selected' : ''); ?>><?php echo e($meses_nombres[$i-1]); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                        <select name="anio" class="px-3 py-2 border border-gray-300 rounded-md">
                            <?php for($i = now()->year - 5; $i <= now()->year + 1; $i++): ?>
                                <option value="<?php echo e($i); ?>" <?php echo e($anio == $i ? 'selected' : ''); ?>><?php echo e($i); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded">
                            Filtrar
                        </button>
                    </div>
                </form>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                
                
                <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="text-3xl text-green-500">📥</div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Ingresos</p>
                                <p class="text-2xl font-bold text-green-600">$<?php echo e(number_format($total_ingresos, 2)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="text-3xl text-red-500">📤</div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Egresos</p>
                                <p class="text-2xl font-bold text-red-600">$<?php echo e(number_format($total_egresos, 2)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="text-3xl text-blue-500">⚖️</div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Balance</p>
                                <p class="text-2xl font-bold <?php echo e($balance >= 0 ? 'text-blue-600' : 'text-red-600'); ?>">$<?php echo e(number_format($balance, 2)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="bg-purple-50 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="text-3xl text-purple-500">📋</div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Movimientos</p>
                                <p class="text-2xl font-bold text-purple-600"><?php echo e(count($movimientos_recientes)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Resumen por Departamento</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Departamento</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Ingresos</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Egresos</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $resumen_departamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $depto => $datos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-2 font-semibold"><?php echo e($depto); ?></td>
                                        <td class="border border-gray-300 px-4 py-2 text-right text-green-600 font-bold">$<?php echo e(number_format($datos['ingresos'], 2)); ?></td>
                                        <td class="border border-gray-300 px-4 py-2 text-right text-red-600 font-bold">$<?php echo e(number_format($datos['egresos'], 2)); ?></td>
                                        <td class="border border-gray-300 px-4 py-2 text-right <?php echo e($datos['saldo'] >= 0 ? 'text-blue-600' : 'text-red-600'); ?> font-bold">$<?php echo e(number_format($datos['saldo'], 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-center text-gray-500">
                                            No hay datos para mostrar
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Movimientos Recientes</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Fecha</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Detalle</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Departamento</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Ingreso</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Egreso</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $movimientos_recientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-2"><?php echo e($mov->fecha->format('d/m/Y')); ?></td>
                                        <td class="border border-gray-300 px-4 py-2"><?php echo e($mov->detalle); ?></td>
                                        <td class="border border-gray-300 px-4 py-2"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm"><?php echo e($mov->departamento); ?></span></td>
                                        <td class="border border-gray-300 px-4 py-2 text-right">
                                            <?php if($mov->debe > 0): ?>
                                                <span class="text-green-600 font-bold">$<?php echo e(number_format($mov->debe, 2)); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 text-right">
                                            <?php if($mov->haber > 0): ?>
                                                <span class="text-red-600 font-bold">$<?php echo e(number_format($mov->haber, 2)); ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="border border-gray-300 px-4 py-2 text-center text-gray-500">
                                            No hay movimientos
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/dashboard.blade.php ENDPATH**/ ?>