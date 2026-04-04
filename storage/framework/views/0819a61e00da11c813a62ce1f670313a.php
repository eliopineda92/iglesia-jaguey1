<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                
                <div class="mb-6 flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">Estado de Cuenta - Departamento: <span class="text-blue-600"><?php echo e($departamento); ?></span></h1>
                    <div class="flex gap-2">
                        <a href="<?php echo e(route('reportes.web.estado-cuenta', ['mes' => $mes, 'anio' => $anio, 'departamento' => $departamento])); ?>" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            📥 PDF Web
                        </a>
                        <a href="<?php echo e(route('movimientos.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            ← Volver
                        </a>
                    </div>
                </div>

                
                <form method="GET" action="<?php echo e(route('movimientos.reporte')); ?>" class="mb-6 p-4 bg-gray-100 rounded-lg no-print">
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
                                Generar Reporte
                            </button>
                        </div>
                    </div>
                </form>

                
                <div class="mt-8 p-8 border-2 border-gray-800" style="font-family: 'Courier New', monospace; line-height: 1.6;">
                    
                    <div class="text-center mb-6">
                        <div class="border-b-2 border-gray-800 pb-4">
                            <p class="font-bold text-sm uppercase">ESTADO DE CUENTA</p>
                            <p class="font-bold text-sm uppercase">DEPARTAMENTO: <?php echo e($departamento); ?></p>
                            <p class="font-bold text-sm uppercase">DE LA IGLESIA DE DIOS EN CIUDAD ARCE</p>
                            <p class="text-sm uppercase mt-2">CORRESPONDIENTE AL MES DE <?php echo e(strtoupper($nombres_meses[$mes])); ?> DEL AÑO <?php echo e($anio); ?></p>
                        </div>
                    </div>

                    
                    <table class="w-full mb-6" style="border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid #000;">
                                <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 5%;">F</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: left; width: 45%;">DETALLE</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: right; width: 15%;">DEBE</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: right; width: 15%;">HABER</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: right; width: 15%;">SALDO</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">SALDO ANTERIOR</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_anterior, 2)); ?></td>
                            </tr>

                            
                            <?php if($departamento === 'Consejo Local'): ?>
                                
                                <tr style="background-color: #f0f0f0;">
                                    <td style="border: 1px solid #000; padding: 8px; text-align: center;"></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">50% DIEZMOS RECIBIDOS EN EL MES</td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($diezmos_50_porciento, 2)); ?></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right;"></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_anterior + $diezmos_50_porciento, 2)); ?></td>
                                </tr>

                                
                                <tr style="background-color: #f0f0f0;">
                                    <td style="border: 1px solid #000; padding: 8px; text-align: center;"></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">100% OFRENDAS RECIBIDAS CONSEJO LOCAL</td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($total_ofrendas_consejo, 2)); ?></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right;"></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_anterior + $diezmos_50_porciento + $total_ofrendas_consejo, 2)); ?></td>
                                </tr>
                            <?php endif; ?>

                            
                            <?php $contador = 1; $saldo_final = $saldo_anterior; ?>
                            <?php $__empty_1 = true; $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $saldo_final = $mov->saldo; ?>
                                <tr>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: center;"><?php echo e($contador); ?></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: left;"><?php echo e(strtoupper($mov->detalle)); ?></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">
                                        <?php if($mov->debe > 0): ?>
                                            $<?php echo e(number_format($mov->debe, 2)); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">
                                        <?php if($mov->haber > 0): ?>
                                            $<?php echo e(number_format($mov->haber, 2)); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_final, 2)); ?></td>
                                </tr>
                                <?php $contador++; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" style="border: 1px solid #000; padding: 8px; text-align: center; color: #999;">
                                        No hay movimientos en este período
                                    </td>
                                </tr>
                            <?php endif; ?>

                            
                            <tr style="border-top: 2px solid #000;">
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">SUBTOTAL</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($debe_total, 2)); ?></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($haber_total, 2)); ?></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_final, 2)); ?></td>
                            </tr>

                            
                            <tr style="border-bottom: 2px solid #000;">
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">TOTAL</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($debe_total, 2)); ?></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($haber_total, 2)); ?></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">$<?php echo e(number_format($saldo_final, 2)); ?></td>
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
                                    <p style="font-weight: bold; margin-top: 4px;">PASTOR</p>
                                </td>
                                <td style="width: 10%;"></td>
                                <td style="width: 45%; text-align: center; border-top: 1px solid #000;">
                                    <div style="height: 60px;"></div>
                                    <p style="font-weight: bold;">FIRMA</p>
                                    <p style="font-size: 12px; margin-top: 4px;">NOMBRE: ___________________________</p>
                                    <p style="font-weight: bold; margin-top: 4px;">TESORERO</p>
                                </td>
                            </tr>
                        </table>
                    </div>

                    
                    <div class="text-center mt-8">
                        <p style="font-size: 12px; margin-top: 20px;">SELLO: ___________________________</p>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/movimientos/reporte.blade.php ENDPATH**/ ?>