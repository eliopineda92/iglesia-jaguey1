<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Movimientos Contables</h1>
                    <a href="<?php echo e(route('movimientos.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + Nuevo Movimiento
                    </a>
                </div>

                
                <form method="GET" action="<?php echo e(route('movimientos.index')); ?>" class="mb-6 p-4 bg-gray-100 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Departamento</label>
                            <select name="departamento" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="todos">Todos</option>
                                <?php $__currentLoopData = $departamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($dept); ?>" <?php echo e($departamento == $dept ? 'selected' : ''); ?>><?php echo e($dept); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mes</label>
                            <select name="mes" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="todos">Todos</option>
                                <?php $__currentLoopData = $meses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($m); ?>" <?php echo e($mes == $m ? 'selected' : ''); ?>>
                                        <?php echo e(['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'][$m-1]); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                            <select name="anio" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="todos">Todos</option>
                                <?php $__currentLoopData = $anios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($a); ?>" <?php echo e($anio == $a ? 'selected' : ''); ?>><?php echo e($a); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                            <select name="categoria" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="todos">Todas</option>
                                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat); ?>" <?php echo e($categoria == $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Filtrar
                            </button>
                        </div>
                    </div>
                </form>

                
                <?php if(session('success')): ?>
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Fecha</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Departamento</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Detalle</th>
                                <th class="border border-gray-300 px-4 py-2 text-right">Debe</th>
                                <th class="border border-gray-300 px-4 py-2 text-right">Haber</th>
                                <th class="border border-gray-300 px-4 py-2 text-right">Saldo</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Categoría</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-100">
                                    <td class="border border-gray-300 px-4 py-2"><?php echo e($mov->fecha->format('d/m/Y')); ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm"><?php echo e($mov->departamento); ?></span></td>
                                    <td class="border border-gray-300 px-4 py-2"><?php echo e($mov->detalle); ?></td>
                                    <td class="border border-gray-300 px-4 py-2 text-right">
                                        <?php if($mov->debe > 0): ?>
                                            <span class="text-green-600 font-bold">$<?php echo e(number_format($mov->debe, 2)); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-right">
                                        <?php if($mov->haber > 0): ?>
                                            <span class="text-red-600 font-bold">$<?php echo e(number_format($mov->haber, 2)); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-right font-bold">$<?php echo e(number_format($mov->saldo, 2)); ?></td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-sm"><?php echo e($mov->categoria); ?></span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <a href="<?php echo e(route('movimientos.edit', $mov)); ?>" class="text-blue-600 hover:text-blue-800 font-semibold">Editar</a>
                                        <form action="<?php echo e(route('movimientos.destroy', $mov)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="border border-gray-300 px-4 py-2 text-center text-gray-500">No hay movimientos registrados</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="bg-gray-200 font-bold">
                            <tr>
                                <td colspan="3" class="border border-gray-300 px-4 py-2 text-right">TOTALES:</td>
                                <td class="border border-gray-300 px-4 py-2 text-right text-green-600">$<?php echo e(number_format($debe_total, 2)); ?></td>
                                <td class="border border-gray-300 px-4 py-2 text-right text-red-600">$<?php echo e(number_format($haber_total, 2)); ?></td>
                                <td class="border border-gray-300 px-4 py-2 text-right">$<?php echo e(number_format($debe_total - $haber_total, 2)); ?></td>
                                <td colspan="2" class="border border-gray-300 px-4 py-2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                
                <div class="mt-6">
                    <?php echo e($movimientos->links()); ?>

                </div>

                
                <div class="mt-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">📊 Reportes Disponibles</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                        
                        
                        <div style="display: block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">📖</span>
                                <span style="font-size: 18px; font-weight: bold;">Libro Contable</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Registro detallado tipo Excel</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo e(route('movimientos.libro')); ?>" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="<?php echo e(route('reportes.web.libro-contable', ['mes' => ($mes ?? now()->month), 'anio' => ($anio ?? now()->year)])); ?>" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        
                        <div style="display: block; background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">📋</span>
                                <span style="font-size: 18px; font-weight: bold;">Estado de Cuenta</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Reporte contable completo</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo e(route('movimientos.reporte')); ?>" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="<?php echo e(route('reportes.web.estado-cuenta', ['mes' => ($mes ?? now()->month), 'anio' => ($anio ?? now()->year), 'departamento' => ($departamento ?? 'Consejo Local')])); ?>" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        
                        <div style="display: block; background: linear-gradient(135deg, #22C55E 0%, #16A34A 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">📥</span>
                                <span style="font-size: 18px; font-weight: bold;">Ingresos</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Diezmos + Ofrendas</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo e(route('movimientos.reportes.ingresos')); ?>" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="<?php echo e(route('reportes.web.ingresos', ['mes' => ($mes ?? now()->month), 'anio' => ($anio ?? now()->year)])); ?>" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        
                        <div style="display: block; background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">📤</span>
                                <span style="font-size: 18px; font-weight: bold;">Egresos</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Todos los gastos</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo e(route('movimientos.reportes.egresos')); ?>" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="<?php echo e(route('reportes.web.egresos', ['mes' => ($mes ?? now()->month), 'anio' => ($anio ?? now()->year)])); ?>" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        
                        <div style="display: block; background: linear-gradient(135deg, #EAB308 0%, #CA8A04 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">💰</span>
                                <span style="font-size: 18px; font-weight: bold;">Diezmos</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Detalle de diezmos</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo e(route('movimientos.reportes.diezmos')); ?>" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="<?php echo e(route('reportes.web.diezmos', ['mes' => ($mes ?? now()->month), 'anio' => ($anio ?? now()->year)])); ?>" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        
                        <div style="display: block; background: linear-gradient(135deg, #A855F7 0%, #9333EA 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">🙏</span>
                                <span style="font-size: 18px; font-weight: bold;">Ofrendas</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Detalle de ofrendas</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo e(route('movimientos.reportes.ofrendas')); ?>" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="<?php echo e(route('reportes.web.ofrendas', ['mes' => ($mes ?? now()->month), 'anio' => ($anio ?? now()->year)])); ?>" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/movimientos/index.blade.php ENDPATH**/ ?>