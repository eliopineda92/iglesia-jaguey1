@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                {{-- Controles de impresión --}}
                <div class="mb-6 flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">🙏 Reporte de Ofrendas - <span class="text-purple-600">Todos los Departamentos</span></h1>
                    <div class="flex gap-2">
                        <a href="{{ route('reportes.web.ofrendas', ['mes' => $mes, 'anio' => $anio]) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            📥 PDF Web
                        </a>
                        <a href="{{ route('movimientos.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            ← Volver
                        </a>
                    </div>
                </div>

                {{-- Filtros simplificados (sin departamento) --}}
                <form method="GET" action="{{ route('movimientos.reportes.ofrendas') }}" class="mb-6 p-4 bg-gray-100 rounded-lg no-print">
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
                                Generar Reporte
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Reporte estilo Excel --}}
                <div class="mt-8 p-8 border-2 border-gray-800" style="font-family: 'Courier New', monospace; line-height: 1.6;">
                    {{-- Encabezado --}}
                    <div class="text-center mb-6">
                        <div class="border-b-2 border-gray-800 pb-4">
                            <p class="font-bold text-sm uppercase">REPORTE DE OFRENDAS</p>
                            <p class="font-bold text-sm uppercase">OFRENDAS DE CULTO, ESPECIALES Y VIANDAS</p>
                            <p class="font-bold text-sm uppercase">TODOS LOS DEPARTAMENTOS</p>
                            <p class="font-bold text-sm uppercase">DE LA IGLESIA DE DIOS EN CIUDAD ARCE</p>
                            <p class="text-sm uppercase mt-2">CORRESPONDIENTE AL MES DE {{ strtoupper($nombres_meses[$mes]) }} DEL AÑO {{ $anio }}</p>
                        </div>
                    </div>

                    {{-- Tabla --}}
                    <table class="w-full mb-6" style="border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid #000;">
                                <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 5%;">F</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: left; width: 40%;">DETALLE</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 15%;">DEPTO</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: center; width: 15%;">TIPO</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: right; width: 20%;">MONTO</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Saldo anterior --}}
                            <tr>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: left; font-weight: bold;">SALDO ANTERIOR</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">${{ number_format($saldo_anterior, 2) }}</td>
                            </tr>

                            {{-- Movimientos --}}
                            @php $contador = 1; @endphp
                            @forelse($movimientos as $mov)
                                <tr>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $contador }}</td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: left;">{{ strtoupper($mov->detalle) }}</td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 11px;">{{ $mov->departamento }}</td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $mov->categoria }}</td>
                                    <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">${{ number_format($mov->debe, 2) }}</td>
                                </tr>
                                @php $contador++; @endphp
                            @empty
                                <tr>
                                    <td colspan="5" style="border: 1px solid #000; padding: 8px; text-align: center; color: #999;">
                                        No hay ofrendas en este período
                                    </td>
                                </tr>
                            @endforelse

                            {{-- Total --}}
                            <tr style="border-top: 2px solid #000; border-bottom: 2px solid #000;">
                                <td colspan="4" style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">TOTAL OFRENDAS</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">${{ number_format($debe_total, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- Firmas --}}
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

                {{-- Tabla resumen para pantalla --}}
                <div class="mt-8 no-print">
                    <h3 class="text-lg font-bold mb-4">Resumen</h3>
                    <div class="bg-gray-50 p-4 rounded mb-4">
                        <p class="text-sm font-bold text-gray-700">Saldo Anterior: <span class="text-purple-600">${{ number_format($saldo_anterior, 2) }}</span></p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300">
                            <thead class="bg-purple-200">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Fecha</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Detalle</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Depto</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Tipo</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($movimientos as $mov)
                                    <tr class="hover:bg-gray-100">
                                        <td class="border border-gray-300 px-4 py-2">{{ $mov->fecha->format('d/m/Y') }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $mov->detalle }}</td>
                                        <td class="border border-gray-300 px-4 py-2"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">{{ $mov->departamento }}</span></td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $mov->categoria }}</td>
                                        <td class="border border-gray-300 px-4 py-2 text-right font-bold text-purple-600">${{ number_format($mov->debe, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="border border-gray-300 px-4 py-2 text-center text-gray-500">No hay ofrendas registradas</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-purple-200 font-bold">
                                <tr>
                                    <td colspan="4" class="border border-gray-300 px-4 py-2 text-right">TOTAL OFRENDAS:</td>
                                    <td class="border border-gray-300 px-4 py-2 text-right text-purple-600">${{ number_format($debe_total, 2) }}</td>
                                </tr>
                            </tfoot>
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
@endsection
