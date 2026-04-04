<?php $__env->startSection('title', 'Estado de Cuenta'); ?>

<?php $__env->startSection('controls'); ?>
    <button onclick="window.print()">🖨️ Imprimir / Guardar como PDF</button>
    <a href="<?php echo e(route('movimientos.index')); ?>">← Volver a Movimientos</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }

        .report-header p {
            margin: 3px 0;
            font-size: 14px;
        }

        .report-header .title {
            font-weight: bold;
            font-size: 16px;
            margin: 10px 0 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background: white;
            font-weight: bold;
            text-align: center;
        }

        th.text-right, td.text-right {
            text-align: right;
        }

        tr.header-row {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }

        tr.total-row {
            border-top: 2px solid #000;
            font-weight: bold;
        }

        .signatures {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .signature-block {
            flex: 1;
            text-align: center;
            padding-top: 20px;
        }

        .signature-block .line {
            border-top: 1px solid #000;
            height: 60px;
        }

        .signature-block p {
            margin: 4px 0;
            font-size: 12px;
        }

        .signature-block .name {
            font-weight: bold;
            margin-top: 8px;
        }

        .seal {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="report-header">
    <p class="title">ESTADO DE CUENTA</p>
    <p class="title">DEPARTAMENTO: <?php echo e($departamento); ?></p>
    <p class="title">DE LA IGLESIA DE DIOS EN CIUDAD ARCE</p>
    <p>CORRESPONDIENTE AL MES DE <?php echo e(strtoupper($nombres_meses[$mes])); ?> DEL AÑO <?php echo e($anio); ?></p>
</div>

<table>
    <thead>
        <tr class="header-row">
            <th style="width: 5%; text-align: center;">F</th>
            <th style="width: 45%;">DETALLE</th>
            <th style="width: 15%; text-align: right;">DEBE</th>
            <th style="width: 15%; text-align: right;">HABER</th>
            <th style="width: 15%; text-align: right;">SALDO</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td style="font-weight: bold;">SALDO ANTERIOR</td>
            <td></td>
            <td></td>
            <td class="text-right" style="font-weight: bold;">$<?php echo e(number_format($saldo_anterior, 2)); ?></td>
        </tr>

        <?php $contador = 1; $saldo_actual = $saldo_anterior; ?>

        <?php $__empty_1 = true; $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $saldo_actual = $mov->saldo; ?>
            <tr>
                <td style="text-align: center;"><?php echo e($contador); ?></td>
                <td><?php echo e(strtoupper($mov->detalle)); ?></td>
                <td class="text-right">
                    <?php if($mov->debe > 0): ?>
                        $<?php echo e(number_format($mov->debe, 2)); ?>

                    <?php endif; ?>
                </td>
                <td class="text-right">
                    <?php if($mov->haber > 0): ?>
                        $<?php echo e(number_format($mov->haber, 2)); ?>

                    <?php endif; ?>
                </td>
                <td class="text-right" style="font-weight: bold;">$<?php echo e(number_format($mov->saldo, 2)); ?></td>
            </tr>
            <?php $contador++; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" style="text-align: center; color: #999;">
                    No hay movimientos en este período
                </td>
            </tr>
        <?php endif; ?>

        <tr class="total-row">
            <td colspan="2" style="text-align: right;">TOTAL</td>
            <td class="text-right">$<?php echo e(number_format($debe_total, 2)); ?></td>
            <td class="text-right">$<?php echo e(number_format($haber_total, 2)); ?></td>
            <td class="text-right">$<?php echo e(number_format($saldo_actual, 2)); ?></td>
        </tr>
    </tbody>
</table>

<div class="signatures">
    <div class="signature-block">
        <div class="line"></div>
        <p class="name">FIRMA</p>
        <p>NOMBRE: ___________________________</p>
        <p class="name">PASTOR</p>
    </div>
    <div style="flex: 1;"></div>
    <div class="signature-block">
        <div class="line"></div>
        <p class="name">FIRMA</p>
        <p>NOMBRE: ___________________________</p>
        <p class="name">TESORERO</p>
    </div>
</div>

<div class="seal">
    <p>SELLO: ___________________________</p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.report', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\iglesia-jaguey\resources\views/reportes-web/estado-cuenta.blade.php ENDPATH**/ ?>