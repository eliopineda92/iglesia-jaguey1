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
        <tr>
            <td></td>
            <td style="font-weight: bold;">TOTAL SALDO DE CAJA</td>
            <td></td>
            <td></td>
            <td></td>
            <td class="text-right" style="font-weight: bold;">${{ number_format($saldo_anterior, 2) }}</td>
        </tr>

        @php 
            $contador = 1; 
            $saldo_actual = $saldo_anterior;
        @endphp

        @forelse($movimientos as $mov)
            @php 
                $saldo_actual = $saldo_anterior + $mov->debe - $mov->haber;
                $saldo_anterior = $saldo_actual;
            @endphp
            <tr>
                <td style="text-align: center;">{{ $contador }}</td>
                <td>{{ strtoupper($mov->detalle) }}</td>
                <td style="text-align: center; font-size: 11px;">{{ $mov->departamento }}</td>
                <td class="text-right">
                    @if($mov->debe > 0)
                        $ {{ number_format($mov->debe, 2) }}
                    @endif
                </td>
                <td class="text-right">
                    @if($mov->haber > 0)
                        $ {{ number_format($mov->haber, 2) }}
                    @endif
                </td>
                <td class="text-right" style="font-weight: bold;">${{ number_format($saldo_actual, 2) }}</td>
            </tr>
            @php $contador++; @endphp
        @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #999;">
                    No hay movimientos en este período
                </td>
            </tr>
        @endforelse

        <tr class="total-row">
            <td colspan="3" style="text-align: right;">TOTAL</td>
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
@endsection
