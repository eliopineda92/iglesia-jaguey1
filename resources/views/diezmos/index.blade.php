@extends('layouts.app')

@section('title', 'Diezmos')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Diezmos</h1>
    <a href="{{ route('diezmos.create') }}" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
        + Nuevo Diezmo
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

        <select name="estado" class="px-4 py-2 border rounded">
            <option value="">Todos los estados</option>
            <option value="registrado" {{ isset($filtros['estado']) && $filtros['estado'] == 'registrado' ? 'selected' : '' }}>Registrado</option>
            <option value="retrasado" {{ isset($filtros['estado']) && $filtros['estado'] == 'retrasado' ? 'selected' : '' }}>Retrasado</option>
            <option value="pagado" {{ isset($filtros['estado']) && $filtros['estado'] == 'pagado' ? 'selected' : '' }}>Pagado</option>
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
                <th class="px-6 py-3 text-left text-sm font-bold">Miembro</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Monto</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Estado</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Método Pago</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($diezmos as $diezmo)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">{{ $diezmo->fecha->format('d/m/Y') }}</td>
                    <td class="px-6 py-3">{{ $diezmo->miembro ?? 'N/A' }}</td>
                    <td class="px-6 py-3 font-bold text-indigo-600">${{ number_format($diezmo->monto, 2) }}</td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 text-xs rounded 
                            {{ $diezmo->estado == 'pagado' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $diezmo->estado == 'registrado' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $diezmo->estado == 'retrasado' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($diezmo->estado) }}
                        </span>
                    </td>
                    <td class="px-6 py-3">{{ ucfirst(str_replace('_', ' ', $diezmo->metodo_pago)) }}</td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('diezmos.edit', $diezmo) }}" class="text-blue-600 hover:text-blue-800">Editar</a>
                        <form method="POST" action="{{ route('diezmos.destroy', $diezmo) }}" class="inline" onsubmit="return confirm('¿Eliminar este diezmo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-3 text-center text-gray-500">No hay diezmos registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $diezmos->links() }}
</div>
@endsection
