@extends('layouts.app')

@section('title', 'Editar Ingreso')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Ingreso</h1>

    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('ingresos.update', $ingreso) }}">
            @csrf
            @method('PATCH')

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded @error('fecha') border-red-500 @enderror" value="{{ old('fecha', $ingreso->fecha->format('Y-m-d')) }}" required>
                @error('fecha') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Descripción *</label>
                <input type="text" name="descripcion" class="w-full px-4 py-2 border rounded @error('descripcion') border-red-500 @enderror" value="{{ old('descripcion', $ingreso->descripcion) }}" required>
                @error('descripcion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Tipo *</label>
                <select name="tipo" class="w-full px-4 py-2 border rounded @error('tipo') border-red-500 @enderror" required>
                    <option value="diezmo" {{ old('tipo', $ingreso->tipo) == 'diezmo' ? 'selected' : '' }}>Diezmo</option>
                    <option value="ofrenda" {{ old('tipo', $ingreso->tipo) == 'ofrenda' ? 'selected' : '' }}>Ofrenda</option>
                    <option value="vianda" {{ old('tipo', $ingreso->tipo) == 'vianda' ? 'selected' : '' }}>Vianda</option>
                    <option value="otro" {{ old('tipo', $ingreso->tipo) == 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
                @error('tipo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Monto *</label>
                <input type="number" name="monto" step="0.01" class="w-full px-4 py-2 border rounded @error('monto') border-red-500 @enderror" value="{{ old('monto', $ingreso->monto) }}" required>
                @error('monto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Departamento</label>
                <select name="departamento_id" class="w-full px-4 py-2 border rounded">
                    <option value="">Sin departamento</option>
                    @foreach ($departamentos as $depto)
                        <option value="{{ $depto->id }}" {{ old('departamento_id', $ingreso->departamento_id) == $depto->id ? 'selected' : '' }}>
                            {{ $depto->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Notas</label>
                <textarea name="notas" class="w-full px-4 py-2 border rounded" rows="4">{{ old('notas', $ingreso->notas) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Guardar Cambios
                </button>
                <a href="{{ route('ingresos.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
