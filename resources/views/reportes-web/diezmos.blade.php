@extends('layouts.report')

@section('title', 'Reporte de Diezmos')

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
            font-size: 13px;
        }

        .report-header .title {
            font-weight: bold;
            font-size: 14px;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: white;
            font-weight: bold;
        }

        th.text-right, td.text-right {
            text-align: right;
        }

        th.text-center, td.text-center {
            text-align: center;
        }

        tr.header-row {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }

        tr.total-row {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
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
            margin: 3px 0;
            font-size: 11px;
        }

        .signature-block .name {
            font-weight: bold;
            margin-top: 6px;
        }
    </style>
@endsection

@section('content')
<div class="report-header">
    <p class="title">REPORTE DE DIEZMOS</p>
    <p class="title">DEPARTAMENTO: CONSEJO LOCAL</p>
    <p class="title">DE LA IGLESIA DE DIOS EN CIUDAD ARCE</p>
    <p>CORRESPONDIENTE AL MES DE {{ strtoupper($nombres_meses[$mes]) }} DEL AÑO {{ $anio }}</p>
</div>

<table>
    <thead>
        <tr class="header-row">
            <th style="width: 5%; text-align: center;">F</th>
            <th style="width: 60%;">DETALLE</th>
            <th style="width: 25%; text-align: right;">MONTO</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td style="font-weight: bold;">SALDO ANTERIOR</td>
            <td class="text-right" style="font-weight: bold;">${{ number_format($saldo_anterior, 2) }}</td>
        </tr>

        @php $contador = 1; @endphp

        @forelse($movimientos as $mov)
            <tr>
                <td class="text-center">{{ $contador }}</td>
                <td>{{ strtoupper($mov->detalle) }}</td>
                <td class="text-right" style="font-weight: bold;">${{ number_format($mov->debe, 2) }}</td>
            </tr>
            @php $contador++; @endphp
        @empty
            <tr>
                <td colspan="3" style="text-align: center; color: #999;">
                    No hay diezmos en este período
                </td>
            </tr>
        @endforelse

        <tr class="total-row">
            <td colspan="2" style="text-align: right;">TOTAL DIEZMOS</td>
            <td class="text-right">${{ number_format($debe_total, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="signatures">
    <div class="signature-block">
        <div class="line"></div>
        <p class="name">FIRMA</p>
        <p>NOMBRE: ___________________________</p>
        <p class="name">TESORERO</p>
    </div>
    <div style="flex: 1;"></div>
    <div class="signature-block">
        <div class="line"></div>
        <p class="name">FIRMA</p>
        <p>NOMBRE: ___________________________</p>
        <p class="name">PASTOR</p>
    </div>
</div>
@endsection
