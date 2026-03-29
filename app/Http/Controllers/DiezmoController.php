<?php

namespace App\Http\Controllers;

use App\Models\Diezmo;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiezmoController extends Controller
{
    public function index(Request $request)
    {
        $query = Diezmo::with('departamento', 'creador');

        if ($request->filled('mes') && $request->filled('anio')) {
            $query->porMes($request->mes, $request->anio);
        }

        $diezmos = $query->orderBy('fecha', 'desc')->paginate(20);
        
        return view('diezmos.index', [
            'diezmos' => $diezmos,
            'filtros' => $request->only(['mes', 'anio']),
        ]);
    }

    public function create()
    {
        return view('diezmos.create', [
            'departamentos' => Departamento::where('activo', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'nombre_miembro' => 'required|string|max:255',
            'dui' => 'nullable|string|max:20',
            'monto_semana_1' => 'required|numeric|min:0',
            'monto_semana_2' => 'required|numeric|min:0',
            'monto_semana_3' => 'required|numeric|min:0',
            'monto_semana_4' => 'required|numeric|min:0',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'notas' => 'nullable|string',
        ], [
            'fecha.required' => 'La fecha es requerida',
            'nombre_miembro.required' => 'El nombre del miembro es requerido',
        ]);

        $validated['created_by'] = Auth::id();

        Diezmo::create($validated);

        return redirect()->route('diezmos.index')
            ->with('success', 'Diezmo registrado correctamente');
    }

    public function edit(Diezmo $diezmo)
    {
        return view('diezmos.edit', [
            'diezmo' => $diezmo,
            'departamentos' => Departamento::where('activo', true)->get(),
        ]);
    }

    public function update(Request $request, Diezmo $diezmo)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'nombre_miembro' => 'required|string|max:255',
            'dui' => 'nullable|string|max:20',
            'monto_semana_1' => 'required|numeric|min:0',
            'monto_semana_2' => 'required|numeric|min:0',
            'monto_semana_3' => 'required|numeric|min:0',
            'monto_semana_4' => 'required|numeric|min:0',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'notas' => 'nullable|string',
        ]);

        $diezmo->update($validated);

        return redirect()->route('diezmos.index')
            ->with('success', 'Diezmo actualizado correctamente');
    }

    public function destroy(Diezmo $diezmo)
    {
        $diezmo->delete();

        return redirect()->route('diezmos.index')
            ->with('success', 'Diezmo eliminado correctamente');
    }
}
