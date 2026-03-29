#!/bin/bash

# Script para generar vistas CRUD automáticamente
# Módulos: gastos, ofrendas, diezmos

mkdir -p resources/views/{gastos,ofrendas,diezmos}

# ========== GASTOS ==========

cat > resources/views/gastos/index.blade.php << 'EOF'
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
                <option value="{{ $i }}" {{ isset($filtros['mes']) && $filtros['mes'] == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::createFromDate(2024, $i, 1)->format('F') }}</option>
            @endfor
        </select>
        <select name="anio" class="px-4 py-2 border rounded">
            <option value="">Todos los años</option>
            @for ($i = 2024; $i <= 2030; $i++)
                <option value="{{ $i }}" {{ isset($filtros['anio']) && $filtros['anio'] == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Filtrar</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-bold">Fecha</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Descripción</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Tipo</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Monto</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($gastos as $gasto)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">{{ $gasto->fecha->format('d/m/Y') }}</td>
                    <td class="px-6 py-3">{{ $gasto->descripcion }}</td>
                    <td class="px-6 py-3"><span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded">{{ ucfirst(str_replace('_', ' ', $gasto->tipo)) }}</span></td>
                    <td class="px-6 py-3 font-bold text-red-600">${{ number_format($gasto->monto, 2) }}</td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('gastos.edit', $gasto) }}" class="text-blue-600 hover:text-blue-800">Editar</a>
                        <form method="POST" action="{{ route('gastos.destroy', $gasto) }}" class="inline" onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-3 text-center text-gray-500">Sin gastos registrados</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $gastos->links() }}
@endsection
EOF

cat > resources/views/gastos/create.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Nuevo Gasto')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Nuevo Gasto</h1>
    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('gastos.store') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded @error('fecha') border-red-500 @enderror" value="{{ old('fecha') }}" required>
                @error('fecha') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Descripción *</label>
                <input type="text" name="descripcion" class="w-full px-4 py-2 border rounded @error('descripcion') border-red-500 @enderror" value="{{ old('descripcion') }}" required>
                @error('descripcion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Tipo *</label>
                <select name="tipo" class="w-full px-4 py-2 border rounded @error('tipo') border-red-500 @enderror" required>
                    <option value="">Seleccionar</option>
                    <option value="servicios">Servicios</option>
                    <option value="compras">Compras</option>
                    <option value="ayuda_social">Ayuda Social</option>
                    <option value="mantenimiento">Mantenimiento</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Monto *</label>
                <input type="number" name="monto" step="0.01" class="w-full px-4 py-2 border rounded @error('monto') border-red-500 @enderror" value="{{ old('monto') }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Departamento</label>
                <select name="departamento_id" class="w-full px-4 py-2 border rounded">
                    <option value="">Sin departamento</option>
                    @foreach ($departamentos as $depto)
                        <option value="{{ $depto->id }}">{{ $depto->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700">Guardar</button>
                <a href="{{ route('gastos.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
EOF

cat > resources/views/gastos/edit.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Editar Gasto')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Gasto</h1>
    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('gastos.update', $gasto) }}">
            @csrf @method('PATCH')
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded" value="{{ old('fecha', $gasto->fecha->format('Y-m-d')) }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Descripción *</label>
                <input type="text" name="descripcion" class="w-full px-4 py-2 border rounded" value="{{ old('descripcion', $gasto->descripcion) }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Tipo *</label>
                <select name="tipo" class="w-full px-4 py-2 border rounded" required>
                    <option value="servicios" {{ old('tipo', $gasto->tipo) == 'servicios' ? 'selected' : '' }}>Servicios</option>
                    <option value="compras" {{ old('tipo', $gasto->tipo) == 'compras' ? 'selected' : '' }}>Compras</option>
                    <option value="ayuda_social" {{ old('tipo', $gasto->tipo) == 'ayuda_social' ? 'selected' : '' }}>Ayuda Social</option>
                    <option value="mantenimiento" {{ old('tipo', $gasto->tipo) == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                    <option value="otro" {{ old('tipo', $gasto->tipo) == 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Monto *</label>
                <input type="number" name="monto" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto', $gasto->monto) }}" required>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar</button>
                <a href="{{ route('gastos.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
EOF

# ========== OFRENDAS ==========

cat > resources/views/ofrendas/index.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Ofrendas')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Ofrendas</h1>
    <a href="{{ route('ofrendas.create') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Nueva Ofrenda</a>
</div>
<div class="bg-white p-6 rounded-lg shadow-md mb-6">
    <form method="GET" class="flex gap-4">
        <select name="mes" class="px-4 py-2 border rounded">
            <option value="">Todos los meses</option>
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ isset($filtros['mes']) && $filtros['mes'] == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::createFromDate(2024, $i, 1)->format('F') }}</option>
            @endfor
        </select>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Filtrar</button>
    </form>
</div>
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-bold">Fecha</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Descripción</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Monto</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ofrendas as $ofrenda)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">{{ $ofrenda->fecha->format('d/m/Y') }}</td>
                    <td class="px-6 py-3">{{ $ofrenda->descripcion }}</td>
                    <td class="px-6 py-3 font-bold text-blue-600">${{ number_format($ofrenda->monto, 2) }}</td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('ofrendas.edit', $ofrenda) }}" class="text-blue-600 hover:text-blue-800">Editar</a>
                        <form method="POST" action="{{ route('ofrendas.destroy', $ofrenda) }}" class="inline" onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-3 text-center text-gray-500">Sin ofrendas</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $ofrendas->links() }}
@endsection
EOF

cat > resources/views/ofrendas/create.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Nueva Ofrenda')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Nueva Ofrenda</h1>
    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('ofrendas.store') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded" value="{{ old('fecha') }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Descripción *</label>
                <input type="text" name="descripcion" class="w-full px-4 py-2 border rounded" value="{{ old('descripcion') }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Tipo *</label>
                <select name="tipo" class="w-full px-4 py-2 border rounded" required>
                    <option value="">Seleccionar</option>
                    <option value="culto_sabado">Culto Sábado</option>
                    <option value="escuela_sabatica">Escuela Sabática</option>
                    <option value="femenil">Femenil</option>
                    <option value="juvenil">Juvenil</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Monto *</label>
                <input type="number" name="monto" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto') }}" required>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar</button>
                <a href="{{ route('ofrendas.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
EOF

cat > resources/views/ofrendas/edit.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Editar Ofrenda')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Ofrenda</h1>
    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('ofrendas.update', $ofrenda) }}">
            @csrf @method('PATCH')
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded" value="{{ old('fecha', $ofrenda->fecha->format('Y-m-d')) }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Descripción *</label>
                <input type="text" name="descripcion" class="w-full px-4 py-2 border rounded" value="{{ old('descripcion', $ofrenda->descripcion) }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Monto *</label>
                <input type="number" name="monto" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto', $ofrenda->monto) }}" required>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar</button>
                <a href="{{ route('ofrendas.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
EOF

# ========== DIEZMOS ==========

cat > resources/views/diezmos/index.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Diezmos')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Diezmos</h1>
    <a href="{{ route('diezmos.create') }}" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">+ Nuevo Diezmo</a>
</div>
<div class="bg-white p-6 rounded-lg shadow-md mb-6">
    <form method="GET" class="flex gap-4">
        <select name="mes" class="px-4 py-2 border rounded">
            <option value="">Todos los meses</option>
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ isset($filtros['mes']) && $filtros['mes'] == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::createFromDate(2024, $i, 1)->format('F') }}</option>
            @endfor
        </select>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Filtrar</button>
    </form>
</div>
<div class="bg-white rounded-lg shadow-md overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-3 text-left font-bold">Nombre</th>
                <th class="px-4 py-3 text-center font-bold">S1</th>
                <th class="px-4 py-3 text-center font-bold">S2</th>
                <th class="px-4 py-3 text-center font-bold">S3</th>
                <th class="px-4 py-3 text-center font-bold">S4</th>
                <th class="px-4 py-3 text-right font-bold">Total</th>
                <th class="px-4 py-3 text-left font-bold">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($diezmos as $diezmo)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $diezmo->nombre_miembro }}</td>
                    <td class="px-4 py-3 text-center">${{ number_format($diezmo->monto_semana_1, 2) }}</td>
                    <td class="px-4 py-3 text-center">${{ number_format($diezmo->monto_semana_2, 2) }}</td>
                    <td class="px-4 py-3 text-center">${{ number_format($diezmo->monto_semana_3, 2) }}</td>
                    <td class="px-4 py-3 text-center">${{ number_format($diezmo->monto_semana_4, 2) }}</td>
                    <td class="px-4 py-3 text-right font-bold text-purple-600">${{ number_format($diezmo->total, 2) }}</td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('diezmos.edit', $diezmo) }}" class="text-blue-600 hover:text-blue-800">Editar</a>
                        <form method="POST" action="{{ route('diezmos.destroy', $diezmo) }}" class="inline" onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-3 text-center text-gray-500">Sin diezmos</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $diezmos->links() }}
@endsection
EOF

cat > resources/views/diezmos/create.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Nuevo Diezmo')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Nuevo Diezmo</h1>
    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('diezmos.store') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded" value="{{ old('fecha') }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Nombre del Miembro *</label>
                <input type="text" name="nombre_miembro" class="w-full px-4 py-2 border rounded" value="{{ old('nombre_miembro') }}" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">DUI</label>
                <input type="text" name="dui" class="w-full px-4 py-2 border rounded" value="{{ old('dui') }}">
            </div>
            <div class="grid grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Semana 1</label>
                    <input type="number" name="monto_semana_1" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto_semana_1', 0) }}">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Semana 2</label>
                    <input type="number" name="monto_semana_2" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto_semana_2', 0) }}">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Semana 3</label>
                    <input type="number" name="monto_semana_3" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto_semana_3', 0) }}">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Semana 4</label>
                    <input type="number" name="monto_semana_4" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto_semana_4', 0) }}">
                </div>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Guardar</button>
                <a href="{{ route('diezmos.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
EOF

cat > resources/views/diezmos/edit.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Editar Diezmo')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Diezmo</h1>
    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('diezmos.update', $diezmo) }}">
            @csrf @method('PATCH')
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Nombre *</label>
                <input type="text" name="nombre_miembro" class="w-full px-4 py-2 border rounded" value="{{ old('nombre_miembro', $diezmo->nombre_miembro) }}" required>
            </div>
            <div class="grid grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">S1</label>
                    <input type="number" name="monto_semana_1" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto_semana_1', $diezmo->monto_semana_1) }}">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">S2</label>
                    <input type="number" name="monto_semana_2" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto_semana_2', $diezmo->monto_semana_2) }}">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">S3</label>
                    <input type="number" name="monto_semana_3" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto_semana_3', $diezmo->monto_semana_3) }}">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">S4</label>
                    <input type="number" name="monto_semana_4" step="0.01" class="w-full px-4 py-2 border rounded" value="{{ old('monto_semana_4', $diezmo->monto_semana_4) }}">
                </div>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar</button>
                <a href="{{ route('diezmos.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
EOF

echo "✓ Vistas CRUD generadas correctamente"
