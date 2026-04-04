@extends('layouts.app')

@section('title', 'Reporte de Ofrendas')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-8 rounded-lg shadow-md mb-6">
        <!-- Encabezado -->
        <div class="text-center mb-8 border-b-2 pb-6">
            <h1 class="text-3xl font-bold text-gray-800">⛪ Iglesia El Jaguey</h1>
            <h2 class="text-xl font-semibold text-gray-600 mt-2">Reporte de Ofrendas</h2>
            <p class="text-gray-500 mt-2">
                {{ \Carbon\Carbon::createFromDate($anio, $mes, 1)->format('F Y') }}
            </p>
        </div>

        <!-- Tabla -->
        <table class="w-full mb-6">
            <thead>
                <tr class="border-b-2 border-gray-800">
                    <th class="text-left py-2 px-2">Fecha</th>
                    <th class="text-left py-2 px-2">Descripción</th>
                    <th class="text-left py-2 px-2">Propósito</th>
                    <th class="text-left py-2 px-2">Donante</th>
                    <th class="text-right py-2 px-2">Monto</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ofrendas as $ofrenda)
                    <tr class="border-b border-gray-200">
                        <td class="py-2 px-2">{{ $ofrenda->fecha->format('d/m/Y') }}</td>
                        <td class="py-2 px-2">{{ $ofrenda->descripcion }}</td>
                        <td class="py-2 px-2">
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded">
                                {{ ucfirst(str_replace('_', ' ', $ofrenda->proposito)) }}
                            </span>
                        </td>
                        <td class="py-2 px-2">{{ $ofrenda->donante ?? 'Anónimo' }}</td>
                        <td class="py-2 px-2 text-right font-semibold">${{ number_format($ofrenda->monto, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-500">No hay ofrendas para este período</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Total -->
        <div class="flex justify-end mb-6">
            <div class="w-1/3">
                <div class="flex justify-between border-t-2 border-b-2 border-gray-800 py-2 px-2">
                    <span class="font-bold">Total:</span>
                    <span class="font-bold text-lg text-purple-600">${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-xs text-gray-500 pt-4 border-t">
            <p>Reporte generado: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <!-- Botones de Impresión -->
    <div class="text-center">
        <button onclick="window.print()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            🖨️ Imprimir
        </button>
        <a href="{{ route('reportes.mensual', ['mes' => $mes, 'anio' => $anio]) }}" class="ml-2 px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
            ← Volver
        </a>
    </div>
</div>
@endsection
