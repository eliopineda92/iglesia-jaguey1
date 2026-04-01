@extends('layouts.app')

@section('title', 'Gastos')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Gastos</h1>
    <a href="{{ route('gastos.create') }}" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
        + Nuevo Gasto
    </a>
</div>

<div class="bg-white p-6 rounded-lg shadow-md mb-6">
    <form method="GET" class="flex gap-4">
        <select name="mes" class="px-4 py-2 border rounded">
            <option value="">Todos los meses</option>
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ isset($filtros['mes']) && $filtros['mes'] == $i ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::createFromDate(2024, $i, 1)->format('F') }}
                </option>
            @endfor
        </select>

        <select name="anio" class="px-4 py-2 border rounded">
            <option value="">Todos los años</option>
            @for ($i = 2024; $i <= 2030; $i++)
                <option value="{{ $i }}" {{ isset($filtros['anio']) && $filtros['anio'] == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>

        <select name="categoria" class="px-4 py-2 border rounded">
            <option value="">Todas las categorías</option>
            <option value="servicios" {{ isset($filtros['categoria']) && $filtros['categoria'] == 'servicios' ? 'selected' : '' }}>Servicios</option>
            <option value="mantenimiento" {{ isset($filtros['categoria']) && $filtros['categoria'] == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
            <option value="personal" {{ isset($filtros['categoria']) && $filtros['categoria'] == 'personal' ? 'selected' : '' }}>Personal</option>
            <option value="evangelismo" {{ isset($filtros['categoria']) && $filtros['categoria'] == 'evangelismo' ? 'selected' : '' }}>Evangelismo</option>
            <option value="otro" {{ isset($filtros['categoria']) && $filtros['categoria'] == 'otro' ? 'selected' : '' }}>Otro</option>
        </select>

        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Filtrar
        </button>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-bold">Fecha</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Descripción</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Categoría</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Monto</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Departamento</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($gastos as $gasto)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">{{ $gasto->fecha->format('d/m/Y') }}</td>
                    <td class="px-6 py-3">{{ $gasto->descripcion }}</td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded">
                            {{ ucfirst(str_replace('_', ' ', $gasto->categoria)) }}
                        </span>
                    </td>
                    <td class="px-6 py-3 font-bold text-red-600">-${{ number_format($gasto->monto, 2) }}</td>
                    <td class="px-6 py-3">{{ $gasto->departamento->nombre ?? '-' }}</td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('gastos.edit', $gasto) }}" class="text-blue-600 hover:text-blue-800">Editar</a>
                        <form method="POST" action="{{ route('gastos.destroy', $gasto) }}" class="inline" onsubmit="return confirm('¿Eliminar este gasto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-3 text-center text-gray-500">No hay gastos registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $gastos->links() }}
</div>
@endsection
