@extends('layouts.app')

@section('title', 'Dashboard - Contabilidad')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">Dashboard</h1>
    
    <div class="flex gap-4 mb-6">
        <div class="flex gap-4">
            <select name="mes" id="mes" class="px-4 py-2 border rounded" onchange="location.href='?mes='+this.value+'&anio='+document.getElementById('anio').value">
                <option value="">Seleccionar mes</option>
                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $i == $mes ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromDate(2024, $i, 1)->format('F') }}
                    </option>
                @endfor
            </select>

            <select name="anio" id="anio" class="px-4 py-2 border rounded" onchange="location.href='?mes='+document.getElementById('mes').value+'&anio='+this.value">
                @for ($i = 2024; $i <= 2030; $i++)
                    <option value="{{ $i }}" {{ $i == $anio ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
        <div class="text-gray-600 text-sm font-semibold">INGRESOS</div>
        <div class="text-3xl font-bold text-green-600 mt-2">${{ number_format($total_ingresos, 2) }}</div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
        <div class="text-gray-600 text-sm font-semibold">OFRENDAS</div>
        <div class="text-3xl font-bold text-blue-600 mt-2">${{ number_format($total_ofrendas, 2) }}</div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-purple-500">
        <div class="text-gray-600 text-sm font-semibold">DIEZMOS</div>
        <div class="text-3xl font-bold text-purple-600 mt-2">${{ number_format($total_diezmos, 2) }}</div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-red-500">
        <div class="text-gray-600 text-sm font-semibold">GASTOS</div>
        <div class="text-3xl font-bold text-red-600 mt-2">${{ number_format($total_gastos, 2) }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Balance: <span class="text-{{ $balance >= 0 ? 'green' : 'red' }}-600">${{ number_format($balance, 2) }}</span></h2>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-bold mb-4">Acciones Rápidas</h3>
        <div class="flex flex-col gap-2">
            <a href="{{ route('ingresos.create') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">+ Agregar Ingreso</a>
            <a href="{{ route('gastos.create') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">+ Agregar Gasto</a>
            <a href="{{ route('ofrendas.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">+ Agregar Ofrenda</a>
            <a href="{{ route('reportes.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Ver Reportes</a>
        </div>
    </div>
</div>

@if ($actividad_reciente['ingresos']->count() > 0 || $actividad_reciente['gastos']->count() > 0)
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-bold mb-4">Últimos Ingresos</h3>
        <table class="w-full text-sm">
            <tbody>
                @forelse ($actividad_reciente['ingresos'] as $ingreso)
                    <tr class="border-b">
                        <td class="py-2">{{ $ingreso->descripcion }}</td>
                        <td class="py-2 text-right font-bold text-green-600">${{ number_format($ingreso->monto, 2) }}</td>
                    </tr>
                @empty
                    <tr><td class="py-2 text-gray-500">Sin ingresos recientes</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-bold mb-4">Últimos Gastos</h3>
        <table class="w-full text-sm">
            <tbody>
                @forelse ($actividad_reciente['gastos'] as $gasto)
                    <tr class="border-b">
                        <td class="py-2">{{ $gasto->descripcion }}</td>
                        <td class="py-2 text-right font-bold text-red-600">${{ number_format($gasto->monto, 2) }}</td>
                    </tr>
                @empty
                    <tr><td class="py-2 text-gray-500">Sin gastos recientes</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
