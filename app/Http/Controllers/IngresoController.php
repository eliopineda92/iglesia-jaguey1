<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IngresoController extends Controller
{
    public function index(Request $request)
    {
        $query = Ingreso::with('departamento', 'creador');

        if ($request->filled('mes') && $request->filled('anio')) {
            $query->porMes($request->mes, $request->anio);
        }

        if ($request->filled('tipo')) {
            $query->porTipo($request->tipo);
        }

        $ingresos = $query->orderBy('fecha', 'desc')->paginate(20);
        
        return view('ingresos.index', [
            'ingresos' => $ingresos,
            'filtros' => $request->only(['mes', 'anio', 'tipo']),
        ]);
    }

    public function create()
    {
        return view('ingresos.create', [
            'departamentos' => Departamento::where('activo', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:255',
            'tipo' => 'required|in:diezmo,ofrenda,vianda,otro',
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

        Ingreso::create($validated);

        return redirect()->route('ingresos.index')
            ->with('success', 'Ingreso registrado correctamente');
    }

    public function edit(Ingreso $ingreso)
    {
        return view('ingresos.edit', [
            'ingreso' => $ingreso,
            'departamentos' => Departamento::where('activo', true)->get(),
        ]);
    }

    public function update(Request $request, Ingreso $ingreso)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:255',
            'tipo' => 'required|in:diezmo,ofrenda,vianda,otro',
            'monto' => 'required|numeric|min:0.01',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'notas' => 'nullable|string',
        ]);

        $ingreso->update($validated);

        return redirect()->route('ingresos.index')
            ->with('success', 'Ingreso actualizado correctamente');
    }

    public function destroy(Ingreso $ingreso)
    {
        $ingreso->delete();

        return redirect()->route('ingresos.index')
            ->with('success', 'Ingreso eliminado correctamente');
    }
}
