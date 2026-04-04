<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                
                <div class="mb-6 flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">💰 Reporte de Diezmos - <span class="text-yellow-600"><?php echo e($departamento); ?></span></h1>
                    <div class="flex gap-2">
                        <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            🖨️ Imprimir
                        </button>
                        <a href="<?php echo e(route('movimientos.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            ← Volver
                        </a>
                    </div>
                </div>

                
                <form method="GET" action="<?php echo e(route('movimientos.reportes.diezmos')); ?>" class="mb-6 p-4 bg-gray-100 rounded-lg no-print">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Departamento</label>
                            <select name="departamento" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <?php $__currentLoopData = $departamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($dept); ?>" <?php echo e($departamento == $dept ? 'selected' : ''); ?>><?php echo e($dept); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mes</label>
                            <select name="mes" class="w-full px-3 py-2 border border-gray-300 rounded-md">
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
                                <?php $__currentLoopData = $anios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($a); ?>" <?php echo e($anio == $a ? 'selected' : ''); ?>><?php echo e($a); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Generar Reporte
                            </button>
                        </div>
                    </div>
                </form>

                
                <div class="mt-8 p-8 border-2 border-gray-800" style="font-family: 'Courier New', monospace; line-height: 1.6;">
                    
                    <div class="text-center mb-6">
                        <div class="border-b-2 border-gray-800 pb-4">
                            <p class="font-bold text-sm uppercase">REPORTE DE DIEZMOS</p>
                            <p class="font-bold text-sm uppercase">DEPARTAMENTO: <?php echo e($departamento); ?></p>
                            <p class="font-bold text-sm uppercase">DE LA IGLESIA DE DIOS EN CIUDAD ARCE</p>
                            <p class="text-sm uppercase mt-2">CORRESPONDIENTE AL MES DE <?php echo e(['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'][$mes-1]); ?> DEL AÑO <?php echo e($anio); ?></p>
                        </div>
                    </div>

                    
                    <table class="w-full mb-6" style="border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid #000;">
                                <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 5%;">F</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: left; width: 50%;">DETALLE</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 15%;">TIPO</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: right; width: 20%;">MONTO</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">SALDO ANTERIOR</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_anterior, 2)); ?></td>
                            </tr>

                            
                            <?php $contador = 1; ?>
                            <?php $__empty_1 = true; $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: center;"><?php echo e($contador); ?></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: left;"><?php echo e(strtoupper($mov->detalle)); ?></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">
                                        <?php if($mov->debe > 0): ?> ENTRADA <?php else: ?> SALIDA <?php endif; ?>
                                    </td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">
                                        $<?php echo e(number_format($mov->debe > 0 ? $mov->debe : $mov->haber, 2)); ?>

                                    </td>
                                </tr>
                                <?php $contador++; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" style="border: 1px solid #000; padding: 8px; text-align: center; color: #999;">
                                        No hay diezmos en este período
                                    </td>
                                </tr>
                            <?php endif; ?>

                            
                            <tr style="border-top: 2px solid #000;">
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">TOTAL ENTRADAS</td>
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($debe_total, 2)); ?></td>
                            </tr>

                            <tr>
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">TOTAL SALIDAS</td>
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($haber_total, 2)); ?></td>
                            </tr>

                            <tr style="border-bottom: 2px solid #000;">
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">NETO DIEZMOS</td>
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($debe_total - $haber_total, 2)); ?></td>
                            </tr>
                        </tbody>
                    </table>

                    
                    <div class="mt-8">
                        <table class="w-full">
                            <tr>
                                <td style="width: 45%; text-align: center; border-top: 1px solid #000;">
                                    <div style="height: 60px;"></div>
                                    <p style="font-weight: bold;">FIRMA</p>
                                    <p style="font-size: 12px; margin-top: 4px;">NOMBRE: ___________________________</p>
                                    <p style="font-weight: bold; margin-top: 4px;">TESORERO</p>
                                </td>
                                <td style="width: 10%;"></td>
                                <td style="width: 45%; text-align: center; border-top: 1px solid #000;">
                                    <div style="height: 60px;"></div>
                                    <p style="font-weight: bold;">FIRMA</p>
                                    <p style="font-size: 12px; margin-top: 4px;">NOMBRE: ___________________________</p>
                                    <p style="font-weight: bold; margin-top: 4px;">PASTOR</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                
                <div class="mt-8 no-print">
                    <h3 class="text-lg font-bold mb-4">Resumen Detallado</h3>
                    <div class="bg-gray-50 p-4 rounded mb-4">
                        <p class="text-sm font-bold text-gray-700">Saldo Anterior: <span class="text-yellow-600">$<?php echo e(number_format($saldo_anterior, 2)); ?></span></p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300">
                            <thead class="bg-yellow-200">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Fecha</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Detalle</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Tipo</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="hover:bg-gray-100">
                                        <td class="border border-gray-300 px-4 py-2"><?php echo e($mov->fecha->format('d/m/Y')); ?></td>
                                        <td class="border border-gray-300 px-4 py-2"><?php echo e($mov->detalle); ?></td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <?php if($mov->debe > 0): ?>
                                                <span class="text-green-600 font-bold">Entrada</span>
                                            <?php else: ?>
                                                <span class="text-red-600 font-bold">Salida</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 text-right font-bold">$<?php echo e(number_format($mov->debe > 0 ? $mov->debe : $mov->haber, 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-center text-gray-500">No hay diezmos registrados</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="bg-yellow-200 font-bold">
                                <tr>
                                    <td colspan="2" class="border border-gray-300 px-4 py-2 text-right">TOTAL ENTRADAS:</td>
                                    <td colspan="2" class="border border-gray-300 px-4 py-2 text-right text-green-600">$<?php echo e(number_format($debe_total, 2)); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="border border-gray-300 px-4 py-2 text-right">TOTAL SALIDAS:</td>
                                    <td colspan="2" class="border border-gray-300 px-4 py-2 text-right text-red-600">$<?php echo e(number_format($haber_total, 2)); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="border border-gray-300 px-4 py-2 text-right">NETO:</td>
                                    <td colspan="2" class="border border-gray-300 px-4 py-2 text-right">$<?php echo e(number_format($debe_total - $haber_total, 2)); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                
                <style>
                    @media print {
                        .no-print {
                            display: none !important;
                        }
                        body {
                            background: white;
                            margin: 0;
                            padding: 0;
                        }
                        .max-w-6xl {
                            max-width: none;
                        }
                        .bg-white {
                            box-shadow: none;
                            border: none;
                        }
                    }
                </style>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/movimientos/reportes/diezmos.blade.php ENDPATH**/ ?>