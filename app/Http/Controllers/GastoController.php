<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GastoController extends Controller
{
    public function index(Request $request)
    {
        $query = Gasto::with('departamento', 'creador');

        if ($request->filled('mes') && $request->filled('anio')) {
            $query->porMes($request->mes, $request->anio);
        }

        if ($request->filled('tipo')) {
            $query->porTipo($request->tipo);
        }

        $gastos = $query->orderBy('fecha', 'desc')->paginate(20);
        
        return view('gastos.index', [
            'gastos' => $gastos,
            'filtros' => $request->only(['mes', 'anio', 'tipo']),
        ]);
    }

    public function create()
    {
        return view('gastos.create', [
            'departamentos' => Departamento::where('activo', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:255',
            'tipo' => 'required|in:servicios,compras,ayuda_social,mantenimiento,otro',
            'monto' => 'required|numeric|min:0.01',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'notas' => 'nullable|string',
        ], [
            'fecha.required' => 'La fecha es requerida',
            'descripcion.required' => 'La descripción es requerida',
            'monto.required' => 'El monto es requerido',
            'monto.min' => 'El monto debe ser mayor a 0',
        ]);

        $validated['created_by'] = Auth::id();

        Gasto::create($validated);

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto registrado correctamente');
    }

    public function edit(Gasto $gasto)
    {
        return view('gastos.edit', [
            'gasto' => $gasto,
            'departamentos' => Departamento::where('activo', true)->get(),
        ]);
    }

    public function update(Request $request, Gasto $gasto)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:255',
            'tipo' => 'required|in:servicios,compras,ayuda_social,mantenimiento,otro',
            'monto' => 'required|numeric|min:0.01',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'notas' => 'nullable|string',
        ]);

        $gasto->update($validated);

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto actualizado correctamente');
    }

    public function destroy(Gasto $gasto)
    {
        $gasto->delete();

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto eliminado correctamente');
    }
}
