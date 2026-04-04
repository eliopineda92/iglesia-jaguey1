@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Movimientos Contables</h1>
                    <a href="{{ route('movimientos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + Nuevo Movimiento
                    </a>
                </div>

                {{-- Mensajes de éxito --}}
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Reportes Disponibles --}}
                <div class="mt-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">📊 Reportes Disponibles</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                        
                        {{-- Libro Contable --}}
                        <div style="display: block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">📖</span>
                                <span style="font-size: 18px; font-weight: bold;">Libro Contable</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Registro detallado tipo Excel</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('movimientos.libro') }}" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="{{ route('reportes.web.libro-contable', ['mes' => now()->month, 'anio' => now()->year]) }}" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        {{-- Estado de Cuenta --}}
                        <div style="display: block; background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">📋</span>
                                <span style="font-size: 18px; font-weight: bold;">Estado de Cuenta</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Reporte contable completo</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('movimientos.reporte') }}" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="{{ route('reportes.web.estado-cuenta', ['mes' => now()->month, 'anio' => now()->year, 'departamento' => 'Consejo Local']) }}" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        {{-- Ingresos --}}
                        <div style="display: block; background: linear-gradient(135deg, #22C55E 0%, #16A34A 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">📥</span>
                                <span style="font-size: 18px; font-weight: bold;">Ingresos</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Diezmos + Ofrendas</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('movimientos.reportes.ingresos') }}" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="{{ route('reportes.web.ingresos', ['mes' => now()->month, 'anio' => now()->year]) }}" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        {{-- Egresos --}}
                        <div style="display: block; background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">📤</span>
                                <span style="font-size: 18px; font-weight: bold;">Egresos</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Todos los gastos</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('movimientos.reportes.egresos') }}" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="{{ route('reportes.web.egresos', ['mes' => now()->month, 'anio' => now()->year]) }}" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        {{-- Diezmos --}}
                        <div style="display: block; background: linear-gradient(135deg, #EAB308 0%, #CA8A04 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">💰</span>
                                <span style="font-size: 18px; font-weight: bold;">Diezmos</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Detalle de diezmos</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('movimientos.reportes.diezmos') }}" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="{{ route('reportes.web.diezmos', ['mes' => now()->month, 'anio' => now()->year]) }}" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>

                        {{-- Ofrendas --}}
                        <div style="display: block; background: linear-gradient(135deg, #A855F7 0%, #9333EA 100%); color: white; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="display: flex; gap: 12px; margin-bottom: 8px;">
                                <span style="font-size: 24px;">🙏</span>
                                <span style="font-size: 18px; font-weight: bold;">Ofrendas</span>
                            </div>
                            <p style="font-size: 12px; opacity: 0.9; margin: 12px 0;">Detalle de ofrendas</p>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('movimientos.reportes.ofrendas') }}" style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">Ver</a>
                                <a href="{{ route('reportes.web.ofrendas', ['mes' => now()->month, 'anio' => now()->year]) }}" target="_blank" style="flex: 1; background: rgba(255,255,255,0.3); color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; text-align: center; font-size: 12px; border: 1px solid rgba(255,255,255,0.3);">📥 PDF</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
