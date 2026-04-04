@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-8">
                {{-- Controles de impresión --}}
                <div class="mb-6 flex justify-between items-center no-print">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Libro Contable - Caja General</h1>
                        <p class="text-sm text-gray-600">Todos los Departamentos</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('reportes.web.libro-contable', ['mes' => $mes, 'anio' => $anio]) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            📥 PDF Web
                        </a>
                        <a href="{{ route('movimientos.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            ← Volver
                        </a>
                    </div>
                </div>

                {{-- Filtros simplificados --}}
                <form method="GET" action="{{ route('movimientos.libro') }}" class="mb-6 p-4 bg-gray-100 rounded-lg no-print">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mes</label>
                            <select name="mes" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                @foreach($meses as $m)
                                    <option value="{{ $m }}" {{ $mes == $m ? 'selected' : '' }}>
                                        {{ $nombres_meses[$m] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                            <select name="anio" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                @foreach($anios as $a)
                                    <option value="{{ $a }}" {{ $anio == $a ? 'selected' : '' }}>{{ $a }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Generar Libro
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Libro estilo Excel --}}
                <div class="mt-8 p-8 border-2 border-gray-800 print-section" style="font-family: 'Courier New', monospace; font-size: 12px;">
                    {{-- Encabezado --}}
                    <div class="text-center mb-6">
                        <p style="font-style: italic; font-size: 14px; margin-bottom: 2px;">Iglesia de Dios</p>
                        <p style="font-size: 11px; margin-bottom: 8px;">Libros y Registros</p>
                        <div style="border-bottom: 2px solid #000; padding-bottom: 8px;">
                            <p style="font-weight: bold; font-size: 13px; margin: 2px 0;">CONTABILIDAD - CAJA GENERAL DE LA IGLESIA DE DIOS</p>
                            <p style="font-weight: bold; font-size: 11px; margin: 2px 0;">EL JAGUEY - CORRESPONDIENTE AL MES DE {{ strtoupper($nombres_meses[$mes]) }} DEL AÑO {{ $anio }}</p>
                            <p style="font-size: 11px; margin: 4px 0;">TODOS LOS DEPARTAMENTOS</p>
                        </div>
                    </div>

                    {{-- Tabla principal --}}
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
                            {{-- PRIMERA FILA: Saldo anterior (valor final del mes pasado) --}}
                            <tr style="background-color: #e8e8e8; font-weight: bold;">
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px;">SALDO ANTERIOR (Mes Pasado)</td>
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right;">${{ number_format($saldo_anterior, 2) }}</td>
                            </tr>

                            {{-- Resumen de diezmos (100%) --}}
                            <tr style="background-color: #f0f0f0; font-weight: bold;">
                                <td colspan="3" style="border: 1px solid #000; padding: 8px;">100% DIEZMOS RECIBIDOS - CONSEJO LOCAL</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right;">${{ number_format($diezmos_consejo, 2) }}</td>
                                <td style="border: 1px solid #000; padding: 8px;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right;">${{ number_format($saldo_anterior + $diezmos_consejo, 2) }}</td>
                            </tr>

                            {{-- Resumen de ofrendas por departamento (100%) --}}
                            @php $saldo_acumulado = $saldo_anterior + $diezmos_consejo; @endphp
                            @foreach($ofrendas_por_departamento as $departamento => $total_ofrenda)
                                @php $saldo_acumulado += $total_ofrenda; @endphp
                                <tr style="background-color: #f0f0f0; font-weight: bold;">
                                    <td colspan="3" style="border: 1px solid #000; padding: 8px;">100% OFRENDAS RECIBIDAS - {{ strtoupper($departamento) }}</td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">${{ number_format($total_ofrenda, 2) }}</td>
                                    <td style="border: 1px solid #000; padding: 8px;"></td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">${{ number_format($saldo_acumulado, 2) }}</td>
                                </tr>
                            @endforeach

                            {{-- Otros ingresos (línea por línea) --}}
                            @php $contador = 1; @endphp
                            @forelse($otros_ingresos as $mov)
                                @php $saldo_acumulado += $mov->debe; @endphp
                                <tr>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $contador }}</td>
                                    <td style="border: 1px solid #000; padding: 6px;">{{ strtoupper($mov->detalle) }}</td>
                                    <td style="border: 1px solid #000; padding: 6px; font-size: 10px;">{{ $mov->departamento }}</td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: right;">${{ number_format($mov->debe, 2) }}</td>
                                    <td style="border: 1px solid #000; padding: 6px;"></td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: right; font-weight: bold;">${{ number_format($saldo_acumulado, 2) }}</td>
                                </tr>
                                @php $contador++; @endphp
                            @empty
                            @endforelse

                            {{-- Detalle de egresos --}}
                            @php $contador = 1; @endphp
                            @forelse($egresos as $mov)
                                @php $saldo_acumulado -= $mov->haber; @endphp
                                <tr>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $contador }}</td>
                                    <td style="border: 1px solid #000; padding: 6px;">{{ strtoupper($mov->detalle) }}</td>
                                    <td style="border: 1px solid #000; padding: 6px; font-size: 10px;">{{ $mov->departamento }}</td>
                                    <td style="border: 1px solid #000; padding: 6px;"></td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: right;">${{ number_format($mov->haber, 2) }}</td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: right; font-weight: bold;">${{ number_format($saldo_acumulado, 2) }}</td>
                                </tr>
                                @php $contador++; @endphp
                            @empty
                                <tr>
                                    <td colspan="6" style="border: 1px solid #000; padding: 6px; text-align: center; color: #999;">
                                        No hay egresos en este período
                                    </td>
                                </tr>
                            @endforelse

                            {{-- Fila de total final --}}
                            <tr style="border-top: 2px solid #000; font-weight: bold;">
                                <td colspan="3" style="border: 1px solid #000; padding: 6px; text-align: right;">TOTAL FINAL</td>
                                <td style="border: 1px solid #000; padding: 6px; text-align: right;">${{ number_format($total_ingresos, 2) }}</td>
                                <td style="border: 1px solid #000; padding: 6px; text-align: right;">${{ number_format($haber_total, 2) }}</td>
                                <td style="border: 1px solid #000; padding: 6px; text-align: right;">${{ number_format($saldo_acumulado, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- Firmas --}}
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

                {{-- Estilos de impresión --}}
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
@endsection
