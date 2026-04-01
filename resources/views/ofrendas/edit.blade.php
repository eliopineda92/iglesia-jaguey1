@extends('layouts.app')

@section('title', 'Editar Ofrenda')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Ofrenda</h1>

    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('ofrendas.update', $ofrenda) }}">
            @csrf
            @method('PATCH')

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded @error('fecha') border-red-500 @enderror" value="{{ old('fecha', $ofrenda->fecha->format('Y-m-d')) }}" required>
                @error('fecha') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Descripción *</label>
                <input type="text" name="descripcion" class="w-full px-4 py-2 border rounded @error('descripcion') border-red-500 @enderror" value="{{ old('descripcion', $ofrenda->descripcion) }}" required>
                @error('descripcion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Propósito *</label>
                <select name="proposito" class="w-full px-4 py-2 border rounded @error('proposito') border-red-500 @enderror" required>
                    <option value="construccion" {{ old('proposito', $ofrenda->proposito) == 'construccion' ? 'selected' : '' }}>Construcción</option>
                    <option value="misionero" {{ old('proposito', $ofrenda->proposito) == 'misionero' ? 'selected' : '' }}>Misionero</option>
                    <option value="benevolencia" {{ old('proposito', $ofrenda->proposito) == 'benevolencia' ? 'selected' : '' }}>Benevolencia</option>
                    <option value="otro" {{ old('proposito', $ofrenda->proposito) == 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
                @error('proposito') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Monto *</label>
                <input type="number" name="monto" step="0.01" class="w-full px-4 py-2 border rounded @error('monto') border-red-500 @enderror" value="{{ old('monto', $ofrenda->monto) }}" required>
                @error('monto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Donante (Opcional)</label>
                <input type="text" name="donante" class="w-full px-4 py-2 border rounded" value="{{ old('donante', $ofrenda->donante) }}">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Notas</label>
                <textarea name="notas" class="w-full px-4 py-2 border rounded" rows="4">{{ old('notas', $ofrenda->notas) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                    Guardar Cambios
                </button>
                <a href="{{ route('ofrendas.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
