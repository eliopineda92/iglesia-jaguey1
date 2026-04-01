@extends('layouts.app')

@section('title', 'Editar Diezmo')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Diezmo</h1>

    <div class="bg-white p-8 rounded-lg shadow-md">
        <form method="POST" action="{{ route('diezmos.update', $diezmo) }}">
            @csrf
            @method('PATCH')

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Fecha *</label>
                <input type="date" name="fecha" class="w-full px-4 py-2 border rounded @error('fecha') border-red-500 @enderror" value="{{ old('fecha', $diezmo->fecha->format('Y-m-d')) }}" required>
                @error('fecha') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Miembro *</label>
                <input type="text" name="miembro" class="w-full px-4 py-2 border rounded @error('miembro') border-red-500 @enderror" value="{{ old('miembro', $diezmo->miembro) }}" placeholder="Nombre del miembro" required>
                @error('miembro') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Monto *</label>
                <input type="number" name="monto" step="0.01" class="w-full px-4 py-2 border rounded @error('monto') border-red-500 @enderror" value="{{ old('monto', $diezmo->monto) }}" required>
                @error('monto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Estado *</label>
                <select name="estado" class="w-full px-4 py-2 border rounded @error('estado') border-red-500 @enderror" required>
                    <option value="registrado" {{ old('estado', $diezmo->estado) == 'registrado' ? 'selected' : '' }}>Registrado</option>
                    <option value="retrasado" {{ old('estado', $diezmo->estado) == 'retrasado' ? 'selected' : '' }}>Retrasado</option>
                    <option value="pagado" {{ old('estado', $diezmo->estado) == 'pagado' ? 'selected' : '' }}>Pagado</option>
                </select>
                @error('estado') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Método de Pago *</label>
                <select name="metodo_pago" class="w-full px-4 py-2 border rounded @error('metodo_pago') border-red-500 @enderror" required>
                    <option value="efectivo" {{ old('metodo_pago', $diezmo->metodo_pago) == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                    <option value="transferencia" {{ old('metodo_pago', $diezmo->metodo_pago) == 'transferencia' ? 'selected' : '' }}>Transferencia</option>
                    <option value="cheque" {{ old('metodo_pago', $diezmo->metodo_pago) == 'cheque' ? 'selected' : '' }}>Cheque</option>
                    <option value="tarjeta" {{ old('metodo_pago', $diezmo->metodo_pago) == 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                    <option value="otro" {{ old('metodo_pago', $diezmo->metodo_pago) == 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
                @error('metodo_pago') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Notas</label>
                <textarea name="notas" class="w-full px-4 py-2 border rounded" rows="4">{{ old('notas', $diezmo->notas) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Guardar Cambios
                </button>
                <a href="{{ route('diezmos.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
