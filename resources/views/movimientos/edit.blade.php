@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Editar Movimiento</h1>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <strong>Error:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('movimientos.update', $movimiento) }}" method="POST" id="movimientoForm">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        {{-- Fecha --}}
                        <div>
                            <label for="fecha" class="block text-sm font-medium text-gray-700 mb-1">Fecha *</label>
                            <input type="date" name="fecha" id="fecha" class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                                   value="{{ old('fecha', $movimiento->fecha->format('Y-m-d')) }}" required>
                        </div>

                        {{-- Departamento --}}
                        <div>
                            <label for="departamento" class="block text-sm font-medium text-gray-700 mb-1">Departamento *</label>
                            <select name="departamento" id="departamento" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($departamentos as $dept)
                                    <option value="{{ $dept }}" {{ old('departamento', $movimiento->departamento) == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        {{-- Tipo --}}
                        <div>
                            <label for="tipo" class="block text-sm font-medium text-gray-700 mb-1">Tipo *</label>
                            <select name="tipo" id="tipo" class="w-full px-3 py-2 border border-gray-300 rounded-md" required onchange="actualizarCategorias()">
                                <option value="">-- Seleccionar --</option>
                                <option value="Ingreso" {{ old('tipo', $movimiento->tipo) == 'Ingreso' ? 'selected' : '' }}>Ingreso</option>
                                <option value="Egreso" {{ old('tipo', $movimiento->tipo) == 'Egreso' ? 'selected' : '' }}>Egreso</option>
                            </select>
                        </div>

                        {{-- Categoría --}}
                        <div>
                            <label for="categoria" class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                            <select name="categoria" id="categoria" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                                <option value="{{ old('categoria', $movimiento->categoria) }}">{{ old('categoria', $movimiento->categoria) }}</option>
                            </select>
                        </div>
                    </div>

                    {{-- Detalle --}}
                    <div class="mb-6">
                        <label for="detalle" class="block text-sm font-medium text-gray-700 mb-1">Detalle *</label>
                        <input type="text" name="detalle" id="detalle" class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                               value="{{ old('detalle', $movimiento->detalle) }}" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        {{-- Debe --}}
                        <div>
                            <label for="debe" class="block text-sm font-medium text-gray-700 mb-1">Entrada (Debe) $</label>
                            <input type="number" name="debe" id="debe" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                                   value="{{ old('debe', $movimiento->debe) }}">
                            <small class="text-gray-500">Dinero que entra</small>
                        </div>

                        {{-- Haber --}}
                        <div>
                            <label for="haber" class="block text-sm font-medium text-gray-700 mb-1">Salida (Haber) $</label>
                            <input type="number" name="haber" id="haber" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                                   value="{{ old('haber', $movimiento->haber) }}">
                            <small class="text-gray-500">Dinero que sale</small>
                        </div>
                    </div>

                    <div class="mb-6 p-4 bg-gray-100 rounded">
                        <p class="text-sm text-gray-600"><strong>Saldo actual:</strong> ${{ number_format($movimiento->saldo, 2) }}</p>
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('movimientos.index') }}" class="text-gray-600 hover:text-gray-800">← Volver</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Categorías según tipo
    const categoriasIngreso = {!! json_encode($categoriasIngreso) !!};
    const categoriasEgreso = {!! json_encode($categoriasEgreso) !!};

    function actualizarCategorias() {
        const tipo = document.getElementById('tipo').value;
        const categoriaSelect = document.getElementById('categoria');
        const debeInput = document.getElementById('debe');
        const haberInput = document.getElementById('haber');
        
        // Limpiar opciones previas
        categoriaSelect.innerHTML = '';
        
        let opciones = [];
        if (tipo === 'Ingreso') {
            opciones = categoriasIngreso;
            // Bloquear Haber, desbloquear Debe
            debeInput.disabled = false;
            haberInput.disabled = true;
            haberInput.value = 0;
        } else if (tipo === 'Egreso') {
            opciones = categoriasEgreso;
            // Bloquear Debe, desbloquear Haber
            debeInput.disabled = true;
            debeInput.value = 0;
            haberInput.disabled = false;
        } else {
            categoriaSelect.innerHTML = '<option value="">-- Seleccionar tipo primero --</option>';
            debeInput.disabled = false;
            haberInput.disabled = false;
            return;
        }
        
        // Agregar opciones
        categoriaSelect.innerHTML = '<option value="">-- Seleccionar --</option>';
        opciones.forEach(opcion => {
            const opt = document.createElement('option');
            opt.value = opcion;
            opt.textContent = opcion;
            categoriaSelect.appendChild(opt);
        });
    }

    // Ejecutar al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('tipo').value) {
            actualizarCategorias();
        }
    });
</script>

@endsection
