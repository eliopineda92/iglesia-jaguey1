<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📊 Dashboard Contable
            </h2>
            <a href="{{ route('movimientos.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Ver Movimientos
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Filtros --}}
            <div class="mb-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('dashboard') }}" class="flex gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mes</label>
                        <select name="mes" class="px-3 py-2 border border-gray-300 rounded-md">
                            @php $meses_nombres = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']; @endphp
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ $mes == $i ? 'selected' : '' }}>{{ $meses_nombres[$i-1] }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                        <select name="anio" class="px-3 py-2 border border-gray-300 rounded-md">
                            @for($i = now()->year - 5; $i <= now()->year + 1; $i++)
                                <option value="{{ $i }}" {{ $anio == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded">
                            Filtrar
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tarjetas de resumen --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                
                {{-- Ingresos --}}
                <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="text-3xl text-green-500">📥</div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Ingresos</p>
                                <p class="text-2xl font-bold text-green-600">${{ number_format($total_ingresos, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Egresos --}}
                <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="text-3xl text-red-500">📤</div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Egresos</p>
                                <p class="text-2xl font-bold text-red-600">${{ number_format($total_egresos, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Balance --}}
                <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="text-3xl text-blue-500">⚖️</div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Balance</p>
                                <p class="text-2xl font-bold {{ $balance >= 0 ? 'text-blue-600' : 'text-red-600' }}">${{ number_format($balance, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Total Movimientos --}}
                <div class="bg-purple-50 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="text-3xl text-purple-500">📋</div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Movimientos</p>
                                <p class="text-2xl font-bold text-purple-600">{{ count($movimientos_recientes) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Resumen por Departamento --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Resumen por Departamento</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Departamento</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Ingresos</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Egresos</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($resumen_departamentos as $depto => $datos)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-2 font-semibold">{{ $depto }}</td>
                                        <td class="border border-gray-300 px-4 py-2 text-right text-green-600 font-bold">${{ number_format($datos['ingresos'], 2) }}</td>
                                        <td class="border border-gray-300 px-4 py-2 text-right text-red-600 font-bold">${{ number_format($datos['egresos'], 2) }}</td>
                                        <td class="border border-gray-300 px-4 py-2 text-right {{ $datos['saldo'] >= 0 ? 'text-blue-600' : 'text-red-600' }} font-bold">${{ number_format($datos['saldo'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-center text-gray-500">
                                            No hay datos para mostrar
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Movimientos Recientes --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Movimientos Recientes</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Fecha</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Detalle</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Departamento</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Ingreso</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Egreso</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($movimientos_recientes as $mov)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-2">{{ $mov->fecha->format('d/m/Y') }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $mov->detalle }}</td>
                                        <td class="border border-gray-300 px-4 py-2"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">{{ $mov->departamento }}</span></td>
                                        <td class="border border-gray-300 px-4 py-2 text-right">
                                            @if($mov->debe > 0)
                                                <span class="text-green-600 font-bold">${{ number_format($mov->debe, 2) }}</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 text-right">
                                            @if($mov->haber > 0)
                                                <span class="text-red-600 font-bold">${{ number_format($mov->haber, 2) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="border border-gray-300 px-4 py-2 text-center text-gray-500">
                                            No hay movimientos
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
