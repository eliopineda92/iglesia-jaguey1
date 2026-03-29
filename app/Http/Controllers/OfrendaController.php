<?php

namespace App\Http\Controllers;

use App\Models\Ofrenda;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfrendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Ofrenda::with('departamento', 'creador');

        if ($request->filled('mes') && $request->filled('anio')) {
            $query->porMes($request->mes, $request->anio);
        }

        if ($request->filled('tipo')) {
            $query->porTipo($request->tipo);
        }

        $ofrendas = $query->orderBy('fecha', 'desc')->paginate(20);
        
        return view('ofrendas.index', [
            'ofrendas' => $ofrendas,
            'filtros' => $request->only(['mes', 'anio', 'tipo']),
        ]);
    }

    public function create()
    {
        return view('ofrendas.create', [
            'departamentos' => Departamento::where('activo', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:255',
            'tipo' => 'required|in:culto_sabado,culto_miercoles,escuela_sabatica,femenil,juvenil,otro',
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

        Ofrenda::create($validated);

        return redirect()->route('ofrendas.index')
            ->with('success', 'Ofrenda registrada correctamente');
    }

    public function edit(Ofrenda $ofrenda)
    {
        return view('ofrendas.edit', [
            'ofrenda' => $ofrenda,
            'departamentos' => Departamento::where('activo', true)->get(),
        ]);
    }

    public function update(Request $request, Ofrenda $ofrenda)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:255',
            'tipo' => 'required|in:culto_sabado,culto_miercoles,escuela_sabatica,femenil,juvenil,otro',
            'monto' => 'required|numeric|min:0.01',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'notas' => 'nullable|string',
        ]);

        $ofrenda->update($validated);

        return redirect()->route('ofrendas.index')
            ->with('success', 'Ofrenda actualizada correctamente');
    }

    public function destroy(Ofrenda $ofrenda)
    {
        $ofrenda->delete();

        return redirect()->route('ofrendas.index')
            ->with('success', 'Ofrenda eliminada correctamente');
    }
}
