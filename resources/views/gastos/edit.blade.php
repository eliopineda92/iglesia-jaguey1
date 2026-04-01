@extends('layouts.app')

@section('title', 'Editar Gasto')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Gasto</h1>

    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('gastos.update', $gasto) }}">
            @csrf
            @method('PATCH')

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded @error('fecha') border-red-500 @enderror" value="{{ old('fecha', $gasto->fecha->format('Y-m-d')) }}" required>
                @error('fecha') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Descripción *</label>
                <input type="text" name="descripcion" class="w-full px-4 py-2 border rounded @error('descripcion') border-red-500 @enderror" value="{{ old('descripcion', $gasto->descripcion) }}" required>
                @error('descripcion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Categoría *</label>
                <select name="categoria" class="w-full px-4 py-2 border rounded @error('categoria') border-red-500 @enderror" required>
                    <option value="servicios" {{ old('categoria', $gasto->categoria) == 'servicios' ? 'selected' : '' }}>Servicios</option>
                    <option value="mantenimiento" {{ old('categoria', $gasto->categoria) == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                    <option value="personal" {{ old('categoria', $gasto->categoria) == 'personal' ? 'selected' : '' }}>Personal</option>
                    <option value="evangelismo" {{ old('categoria', $gasto->categoria) == 'evangelismo' ? 'selected' : '' }}>Evangelismo</option>
                    <option value="otro" {{ old('categoria', $gasto->categoria) == 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
                @error('categoria') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Monto *</label>
                <input type="number" name="monto" step="0.01" class="w-full px-4 py-2 border rounded @error('monto') border-red-500 @enderror" value="{{ old('monto', $gasto->monto) }}" required>
                @error('monto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Departamento</label>
                <select name="departamento_id" class="w-full px-4 py-2 border rounded">
                    <option value="">Sin departamento</option>
                    @foreach ($departamentos as $depto)
                        <option value="{{ $depto->id }}" {{ old('departamento_id', $gasto->departamento_id) == $depto->id ? 'selected' : '' }}>
                            {{ $depto->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Notas</label>
                <textarea name="notas" class="w-full px-4 py-2 border rounded" rows="4">{{ old('notas', $gasto->notas) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Guardar Cambios
                </button>
                <a href="{{ route('gastos.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
