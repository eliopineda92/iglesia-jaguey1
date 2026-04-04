@extends('layouts.report')

@section('title', 'Libro Contable')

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

        .report-header .subtitle {
            font-weight: bold;
            font-size: 13px;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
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

        tr.summary-row td {
            padding: 8px;
        }

        tr.saldo-anterior-row {
            background-color: #e8e8e8;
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
    </style>
@endsection

@section('content')
<div class="report-header">
    <p style="font-style: italic;">Iglesia de Dios</p>
    <p style="font-size: 11px;">Libros y Registros</p>
    <div class="title">CONTABILIDAD - CAJA GENERAL DE LA IGLESIA DE DIOS</div>
    <div class="subtitle">EL JAGUEY - CORRESPONDIENTE AL MES DE {{ strtoupper($nombres_meses[$mes]) }} DEL AÑO {{ $anio }}</div>
    <p>TODOS LOS DEPARTAMENTOS</p>
</div>

<table>
    <thead>
        <tr class="header-row">
            <th style="width: 8%; text-align: center;">F</th>
            <th style="width: 35%;">DETALLE</th>
            <th style="width: 12%; text-align: center;">DEPTO</th>
            <th style="width: 12%; text-align: right;">DEBE</th>
            <th style="width: 12%; text-align: right;">HABER</th>
            <th style="width: 15%; text-align: right;">SALDO</th>
        </tr>
    </thead>
    <tbody>
        {{-- Saldo anterior (si existe) --}}
        @if($saldo_anterior > 0)
            <tr class="saldo-anterior-row">
                <td></td>
                <td>SALDO ANTERIOR (Mes Pasado)</td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-right">${{ number_format($saldo_anterior, 2) }}</td>
            </tr>
        @endif

        {{-- Resumen de diezmos (100%) --}}
        <tr class="summary-row">
            <td colspan="3">100% DIEZMOS RECIBIDOS - CONSEJO LOCAL</td>
            <td class="text-right">${{ number_format($diezmos_consejo, 2) }}</td>
            <td></td>
            <td class="text-right">${{ number_format($saldo_anterior + $diezmos_consejo, 2) }}</td>
        </tr>

        {{-- Resumen de ofrendas por departamento (100%) --}}
        @php $saldo_acumulado = $saldo_anterior + $diezmos_consejo; @endphp
        @foreach($ofrendas_por_departamento as $departamento => $total_ofrenda)
            @php $saldo_acumulado += $total_ofrenda; @endphp
            <tr class="summary-row">
                <td colspan="3">100% OFRENDAS RECIBIDAS - {{ strtoupper($departamento) }}</td>
                <td class="text-right">${{ number_format($total_ofrenda, 2) }}</td>
                <td></td>
                <td class="text-right">${{ number_format($saldo_acumulado, 2) }}</td>
            </tr>
        @endforeach

        {{-- Otros ingresos (línea por línea) --}}
        @php $contador = 1; @endphp
        @forelse($otros_ingresos as $mov)
            @php $saldo_acumulado += $mov->debe; @endphp
            <tr>
                <td style="text-align: center;">{{ $contador }}</td>
                <td>{{ strtoupper($mov->detalle) }}</td>
                <td style="text-align: center; font-size: 11px;">{{ $mov->departamento }}</td>
                <td class="text-right">${{ number_format($mov->debe, 2) }}</td>
                <td></td>
                <td class="text-right" style="font-weight: bold;">${{ number_format($saldo_acumulado, 2) }}</td>
            </tr>
            @php $contador++; @endphp
        @empty
        @endforelse

        {{-- Detalle de egresos --}}
        @php $contador = 1; @endphp
        @forelse($egresos as $mov)
            @php $saldo_acumulado -= $mov->haber; @endphp
            <tr>
                <td style="text-align: center;">{{ $contador }}</td>
                <td>{{ strtoupper($mov->detalle) }}</td>
                <td style="text-align: center; font-size: 11px;">{{ $mov->departamento }}</td>
                <td></td>
                <td class="text-right">${{ number_format($mov->haber, 2) }}</td>
                <td class="text-right" style="font-weight: bold;">${{ number_format($saldo_acumulado, 2) }}</td>
            </tr>
            @php $contador++; @endphp
        @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #999;">
                    No hay movimientos en este período
                </td>
            </tr>
        @endforelse

        {{-- Fila de total final --}}
        <tr class="total-row">
            <td colspan="3">TOTAL FINAL</td>
            <td class="text-right">${{ number_format($total_ingresos, 2) }}</td>
            <td class="text-right">${{ number_format($haber_total, 2) }}</td>
            <td class="text-right">${{ number_format($saldo_acumulado, 2) }}</td>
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
@endsection
