<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-8">
                
                <div class="mb-6 flex justify-between items-center no-print">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Libro Contable - Caja General</h1>
                        <p class="text-sm text-gray-600">Todos los Departamentos</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="<?php echo e(route('reportes.web.libro-contable', ['mes' => $mes, 'anio' => $anio])); ?>" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            📥 PDF Web
                        </a>
                        <a href="<?php echo e(route('movimientos.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            ← Volver
                        </a>
                    </div>
                </div>

                
                <form method="GET" action="<?php echo e(route('movimientos.libro')); ?>" class="mb-6 p-4 bg-gray-100 rounded-lg no-print">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mes</label>
                            <select name="mes" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <?php $__currentLoopData = $meses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($m); ?>" <?php echo e($mes == $m ? 'selected' : ''); ?>>
                                        <?php echo e($nombres_meses[$m]); ?>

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
                                Generar Libro
                            </button>
                        </div>
                    </div>
                </form>

                
                <div class="mt-8 p-8 border-2 border-gray-800 print-section" style="font-family: 'Courier New', monospace; font-size: 12px;">
                    
                    <div class="text-center mb-6">
                        <p style="font-style: italic; font-size: 14px; margin-bottom: 2px;">Iglesia de Dios</p>
                        <p style="font-size: 11px; margin-bottom: 8px;">Libros y Registros</p>
                        <div style="border-bottom: 2px solid #000; padding-bottom: 8px;">
                            <p style="font-weight: bold; font-size: 13px; margin: 2px 0;">CONTABILIDAD - CAJA GENERAL DE LA IGLESIA DE DIOS</p>
                            <p style="font-weight: bold; font-size: 11px; margin: 2px 0;">EL JAGUEY - CORRESPONDIENTE AL MES DE <?php echo e(strtoupper($nombres_meses[$mes])); ?> DEL AÑO <?php echo e($anio); ?></p>
                            <p style="font-size: 11px; margin: 4px 0;">TODOS LOS DEPARTAMENTOS</p>
                        </div>
                    </div>

                    
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
                        <thead>
                            <tr style="border-top: 2px solid #000; border-bottom: 2px solid #000;">
                                <th style="border: 1px solid #000; padding: 6px; text-align: center; width: 8%; font-weight: bold;">F</th>
                                <th style="border: 1px solid #000; padding: 6px; text-align: left; width: 35%; font-weight: bold;">DETALLE</th>
                                <th style="border: 1px solid #000; padding: 6px; text-align: left; width: 12%; font-weight: bold;">DEPTO</th>
                                <th style="border: 1px solid #000; padding: 6px; text-align: right; width: 12%; font-weight: bold;">DEBE</th>
                                <th style="border: 1px solid #000; padding: 6px; text-align: right; width: 12%; font-weight: bold;">HABER</th>
                                <th style="border: 1px solid #000; padding: 6px; text-align: right; width: 15%; font-weight: bold;">SALDO</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr style="background-color: #e8e8e8; font-weight: bold;">
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px;">SALDO ANTERIOR (Mes Pasado)</td>
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right;">$<?php echo e(number_format($saldo_anterior, 2)); ?></td>
                            </tr>

                            
                            <tr style="background-color: #f0f0f0; font-weight: bold;">
                                <td colspan="3" style="border: 1px solid #000; padding: 8px;">100% DIEZMOS RECIBIDOS - CONSEJO LOCAL</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right;">$<?php echo e(number_format($diezmos_consejo, 2)); ?></td>
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right;">$<?php echo e(number_format($saldo_anterior + $diezmos_consejo, 2)); ?></td>
                            </tr>

                            
                            <?php $saldo_acumulado = $saldo_anterior + $diezmos_consejo; ?>
                            <?php $__currentLoopData = $ofrendas_por_departamento; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $departamento => $total_ofrenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $saldo_acumulado += $total_ofrenda; ?>
                                <tr style="background-color: #f0f0f0; font-weight: bold;">
                                    <td colspan="3" style="border: 1px solid #000; padding: 8px;">100% OFRENDAS RECIBIDAS - <?php echo e(strtoupper($departamento)); ?></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">$<?php echo e(number_format($total_ofrenda, 2)); ?></td>
                                    <td style="border: 1px solid #000; padding: 8px;"></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">$<?php echo e(number_format($saldo_acumulado, 2)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            
                            <?php $contador = 1; ?>
                            <?php $__empty_1 = true; $__currentLoopData = $otros_ingresos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $saldo_acumulado += $mov->debe; ?>
                                <tr>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: center;"><?php echo e($contador); ?></td>
                                    <td style="border: 1px solid #000; padding: 6px;"><?php echo e(strtoupper($mov->detalle)); ?></td>
                                    <td style="border: 1px solid #000; padding: 6px; font-size: 10px;"><?php echo e($mov->departamento); ?></td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: right;">$<?php echo e(number_format($mov->debe, 2)); ?></td>
                                    <td style="border: 1px solid #000; padding: 6px;"></td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_acumulado, 2)); ?></td>
                                </tr>
                                <?php $contador++; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <?php endif; ?>

                            
                            <?php $contador = 1; ?>
                            <?php $__empty_1 = true; $__currentLoopData = $egresos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $saldo_acumulado -= $mov->haber; ?>
                                <tr>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: center;"><?php echo e($contador); ?></td>
                                    <td style="border: 1px solid #000; padding: 6px;"><?php echo e(strtoupper($mov->detalle)); ?></td>
                                    <td style="border: 1px solid #000; padding: 6px; font-size: 10px;"><?php echo e($mov->departamento); ?></td>
                                    <td style="border: 1px solid #000; padding: 6px;"></td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: right;">$<?php echo e(number_format($mov->haber, 2)); ?></td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_acumulado, 2)); ?></td>
                                </tr>
                                <?php $contador++; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" style="border: 1px solid #000; padding: 6px; text-align: center; color: #999;">
                                        No hay egresos en este período
                                    </td>
                                </tr>
                            <?php endif; ?>

                            
                            <tr style="border-top: 2px solid #000; font-weight: bold;">
                                <td colspan="3" style="border: 1px solid #000; padding: 6px; text-align: right;">TOTAL FINAL</td>
                                <td style="border: 1px solid #000; padding: 6px; text-align: right;">$<?php echo e(number_format($total_ingresos, 2)); ?></td>
                                <td style="border: 1px solid #000; padding: 6px; text-align: right;">$<?php echo e(number_format($haber_total, 2)); ?></td>
                                <td style="border: 1px solid #000; padding: 6px; text-align: right;">$<?php echo e(number_format($saldo_acumulado, 2)); ?></td>
                            </tr>
                        </tbody>
                    </table>

                    
                    <div style="margin-top: 40px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 45%; text-align: center;">
                                    <div style="height: 50px; border-top: 1px solid #000; padding-top: 8px;">
                                        <p style="font-weight: bold; margin: 2px 0;">FIRMA</p>
                                        <p style="margin: 4px 0;">NOMBRE: ___________________________</p>
                                        <p style="font-weight: bold; margin: 2px 0;">PASTOR</p>
                                    </div>
                                </td>
                                <td style="width: 10%;"></td>
                                <td style="width: 45%; text-align: center;">
                                    <div style="height: 50px; border-top: 1px solid #000; padding-top: 8px;">
                                        <p style="font-weight: bold; margin: 2px 0;">FIRMA</p>
                                        <p style="margin: 4px 0;">NOMBRE: ___________________________</p>
                                        <p style="font-weight: bold; margin: 2px 0;">TESORERO</p>
                                    </div>
                                </td>
                            </tr>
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
                        .max-w-7xl {
                            max-width: none;
                        }
                        .bg-white {
                            box-shadow: none;
                            border: none;
                        }
                        .print-section {
                            page-break-inside: avoid;
                        }
                    }
                </style>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/movimientos/libro.blade.php ENDPATH**/ ?>