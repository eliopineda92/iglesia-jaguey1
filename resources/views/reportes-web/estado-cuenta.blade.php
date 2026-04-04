@extends('layouts.report')

@section('title', 'Estado de Cuenta')

@section('controls')
    <button onclick="window.print()">🖨️ Imprimir / Guardar como PDF</button>
    <a href="{{ route('movimientos.index') }}">← Volver a Movimientos</a>
@endsection

@section('styles')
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

        tr.summary-row {
            background-color: #f0f0f0;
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
@endsection

@section('content')
<div class="report-header">
    <p class="title">ESTADO DE CUENTA</p>
    <p class="title">DEPARTAMENTO: {{ $departamento }}</p>
    <p class="title">DE LA IGLESIA DE DIOS EN CIUDAD ARCE</p>
    <p>CORRESPONDIENTE AL MES DE {{ strtoupper($nombres_meses[$mes]) }} DEL AÑO {{ $anio }}</p>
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
        {{-- PRIMERA FILA: SALDO ANTERIOR --}}
        <tr>
            <td></td>
            <td style="font-weight: bold;">SALDO ANTERIOR</td>
            <td></td>
            <td></td>
            <td class="text-right" style="font-weight: bold;">${{ number_format($saldo_anterior, 2) }}</td>
        </tr>

        {{-- PARA CONSEJO LOCAL: Filas de resumen después del saldo anterior --}}
        @if($departamento === 'Consejo Local')
            {{-- Fila: 50% Diezmos Recibidos en el Mes --}}
            <tr class="summary-row">
                <td></td>
                <td>50% DIEZMOS RECIBIDOS EN EL MES</td>
                <td class="text-right">${{ number_format($diezmos_50_porciento, 2) }}</td>
                <td></td>
                <td class="text-right">${{ number_format($saldo_anterior + $diezmos_50_porciento, 2) }}</td>
            </tr>

            {{-- Fila: 100% Ofrendas Recibidas Consejo Local --}}
            <tr class="summary-row">
                <td></td>
                <td>100% OFRENDAS RECIBIDAS CONSEJO LOCAL</td>
                <td class="text-right">${{ number_format($total_ofrendas_consejo, 2) }}</td>
                <td></td>
                <td class="text-right">${{ number_format($saldo_anterior + $diezmos_50_porciento + $total_ofrendas_consejo, 2) }}</td>
            </tr>
        @endif

        {{-- MOVIMIENTOS DETALLADOS --}}
        @php $contador = 1; $saldo_actual = $saldo_anterior; @endphp

        @forelse($movimientos as $mov)
            @php $saldo_actual = $mov->saldo; @endphp
            <tr>
                <td style="text-align: center;">{{ $contador }}</td>
                <td>{{ strtoupper($mov->detalle) }}</td>
                <td class="text-right">
                    @if($mov->debe > 0)
                        ${{ number_format($mov->debe, 2) }}
                    @endif
                </td>
                <td class="text-right">
                    @if($mov->haber > 0)
                        ${{ number_format($mov->haber, 2) }}
                    @endif
                </td>
                <td class="text-right" style="font-weight: bold;">${{ number_format($mov->saldo, 2) }}</td>
            </tr>
            @php $contador++; @endphp
        @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #999;">
                    No hay movimientos en este período
                </td>
            </tr>
        @endforelse

        {{-- FILA DE TOTAL --}}
        <tr class="total-row">
            <td colspan="2" style="text-align: right;">TOTAL</td>
            <td class="text-right">${{ number_format($debe_total, 2) }}</td>
            <td class="text-right">${{ number_format($haber_total, 2) }}</td>
            <td class="text-right">${{ number_format($saldo_actual, 2) }}</td>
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
@endsection
