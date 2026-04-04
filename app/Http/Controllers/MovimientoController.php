<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovimientoController extends Controller
{
    public function index(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        $categoria = $request->get('categoria');
        $departamento = $request->get('departamento', 'Consejo Local');

        $query = Movimiento::query();

        if ($mes != 'todos') {
            $query->where('mes', $mes);
        }

        if ($anio != 'todos') {
            $query->where('anio', $anio);
        }

        if ($departamento && $departamento != 'todos') {
            $query->where('departamento', $departamento);
        }

        if ($categoria && $categoria != 'todos') {
            $query->where('categoria', $categoria);
        }

        $movimientos = $query->orderBy('fecha', 'asc')->paginate(15);
        
        // Calcular totales
        $debe_total = $query->sum('debe');
        $haber_total = $query->sum('haber');

        $meses = range(1, 12);
        $anios = range(now()->year - 5, now()->year + 1);
        $categorias = Movimiento::CATEGORIAS;
        $departamentos = Movimiento::DEPARTAMENTOS;

        return view('movimientos.index', compact(
            'movimientos', 'mes', 'anio', 'categoria', 'departamento', 'meses', 'anios', 'categorias', 'departamentos',
            'debe_total', 'haber_total'
        ));
    }

    public function create()
    {
        $departamentos = Movimiento::DEPARTAMENTOS;
        $categoriasIngreso = Movimiento::CATEGORIAS_INGRESO;
        $categoriasEgreso = Movimiento::CATEGORIAS_EGRESO;
        return view('movimientos.create', compact('departamentos', 'categoriasIngreso', 'categoriasEgreso'));
    }

    public function store(Request $request)
    {
        $tipo = $request->get('tipo');
        
        // Validar categoría según tipo
        $categoriasValidas = ($tipo === 'Ingreso') 
            ? Movimiento::CATEGORIAS_INGRESO 
            : Movimiento::CATEGORIAS_EGRESO;

        $validated = $request->validate([
            'fecha' => 'required|date',
            'detalle' => 'required|string|max:255',
            'debe' => 'nullable|numeric|min:0',
            'haber' => 'nullable|numeric|min:0',
            'tipo' => 'required|in:Ingreso,Egreso',
            'categoria' => 'required|in:' . implode(',', $categoriasValidas),
            'departamento' => 'required|in:' . implode(',', Movimiento::DEPARTAMENTOS),
        ]);

        // Asegurar valores válidos
        $validated['debe'] = $validated['debe'] ?? 0;
        $validated['haber'] = $validated['haber'] ?? 0;

        // Bloquear campos contrarios
        if ($tipo === 'Ingreso') {
            $validated['haber'] = 0;
        } else {
            $validated['debe'] = 0;
        }

        $fecha = \Carbon\Carbon::parse($validated['fecha']);
        $validated['mes'] = $fecha->month;
        $validated['anio'] = $fecha->year;
        $validated['created_by'] = Auth::id();

        // Calcular saldo
        $saldo_anterior = Movimiento::where('mes', $validated['mes'])
            ->where('anio', $validated['anio'])
            ->where('departamento', $validated['departamento'])
            ->orderBy('fecha', 'desc')
            ->first();

        $saldo_anterior_valor = $saldo_anterior ? $saldo_anterior->saldo : 0;
        $validated['saldo'] = $saldo_anterior_valor + $validated['debe'] - $validated['haber'];

        Movimiento::create($validated);

        return redirect()->route('movimientos.index')->with('success', 'Movimiento registrado correctamente.');
    }

    public function show(Movimiento $movimiento)
    {
        return view('movimientos.show', compact('movimiento'));
    }

    public function edit(Movimiento $movimiento)
    {
        $departamentos = Movimiento::DEPARTAMENTOS;
        $categoriasIngreso = Movimiento::CATEGORIAS_INGRESO;
        $categoriasEgreso = Movimiento::CATEGORIAS_EGRESO;
        return view('movimientos.edit', compact('movimiento', 'departamentos', 'categoriasIngreso', 'categoriasEgreso'));
    }

    public function update(Request $request, Movimiento $movimiento)
    {
        $tipo = $request->get('tipo');
        
        // Validar categoría según tipo
        $categoriasValidas = ($tipo === 'Ingreso') 
            ? Movimiento::CATEGORIAS_INGRESO 
            : Movimiento::CATEGORIAS_EGRESO;

        $validated = $request->validate([
            'fecha' => 'required|date',
            'detalle' => 'required|string|max:255',
            'debe' => 'nullable|numeric|min:0',
            'haber' => 'nullable|numeric|min:0',
            'tipo' => 'required|in:Ingreso,Egreso',
            'categoria' => 'required|in:' . implode(',', $categoriasValidas),
            'departamento' => 'required|in:' . implode(',', Movimiento::DEPARTAMENTOS),
        ]);

        // Asegurar valores válidos
        $validated['debe'] = $validated['debe'] ?? 0;
        $validated['haber'] = $validated['haber'] ?? 0;

        // Bloquear campos contrarios
        if ($tipo === 'Ingreso') {
            $validated['haber'] = 0;
        } else {
            $validated['debe'] = 0;
        }

        $fecha = \Carbon\Carbon::parse($validated['fecha']);
        $validated['mes'] = $fecha->month;
        $validated['anio'] = $fecha->year;

        // Recalcular saldo
        $saldo_anterior = Movimiento::where('mes', $validated['mes'])
            ->where('anio', $validated['anio'])
            ->where('departamento', $validated['departamento'])
            ->where('fecha', '<', $fecha)
            ->orderBy('fecha', 'desc')
            ->first();

        $saldo_anterior_valor = $saldo_anterior ? $saldo_anterior->saldo : 0;
        $validated['saldo'] = $saldo_anterior_valor + $validated['debe'] - $validated['haber'];

        $movimiento->update($validated);

        return redirect()->route('movimientos.index')->with('success', 'Movimiento actualizado correctamente.');
    }

    public function destroy(Movimiento $movimiento)
    {
        $movimiento->delete();
        return redirect()->route('movimientos.index')->with('success', 'Movimiento eliminado correctamente.');
    }

    // Reporte unificado (Estado de Cuenta) - CON FILTRO POR DEPARTAMENTO
    public function reporte(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        $departamento = $request->get('departamento', 'Consejo Local');

        $saldo_anterior = Movimiento::obtenerSaldoAnteriorPorDepartamento($mes, $anio, $departamento);

        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->where('departamento', $departamento)
            ->orderBy('fecha', 'asc')
            ->get();

        $debe_total = $movimientos->sum('debe');
        $haber_total = $movimientos->sum('haber');

        // Para Consejo Local: calcular 50% diezmos y 100% ofrendas
        $diezmos_50_porciento = 0;
        $total_ofrendas_consejo = 0;

        if ($departamento === 'Consejo Local') {
            // Obtener 100% de diezmos del Consejo Local en este mes
            $diezmos_100 = Movimiento::where('mes', $mes)
                ->where('anio', $anio)
                ->where('departamento', 'Consejo Local')
                ->where('categoria', 'Diezmo')
                ->sum('debe');
            $diezmos_50_porciento = $diezmos_100 * 0.5;

            // Obtener todas las ofrendas (Ofrenda de Culto y Ofrenda Especial) del Consejo Local
            $total_ofrendas_consejo = Movimiento::where('mes', $mes)
                ->where('anio', $anio)
                ->where('departamento', 'Consejo Local')
                ->whereIn('categoria', ['Ofrenda de Culto', 'Ofrenda Especial'])
                ->sum('debe');
        }

        $meses = range(1, 12);
        $anios = range(now()->year - 5, now()->year + 1);
        $departamentos = Movimiento::DEPARTAMENTOS;

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('movimientos.reporte', compact(
            'movimientos', 'mes', 'anio', 'departamento', 'saldo_anterior', 'debe_total', 'haber_total',
            'diezmos_50_porciento', 'total_ofrendas_consejo', 'meses', 'anios', 'departamentos', 'nombres_meses'
        ));
    }

    // Libro contable (Caja General - Todos los departamentos)
    public function libro(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);

        // Obtener el saldo anterior (saldo final del mes pasado, suma de todos los departamentos)
        $saldo_anterior = Movimiento::obtenerSaldoAnterior($mes, $anio);

        // Obtener diezmos del Consejo Local
        $diezmos_consejo = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->where('departamento', 'Consejo Local')
            ->where('categoria', 'Diezmo')
            ->sum('debe');

        // Obtener SOLO ofrendas (Ofrenda de Culto y Ofrenda Especial) por departamento
        $departamentos_list = Movimiento::DEPARTAMENTOS;
        $ofrendas_por_departamento = [];
        
        foreach ($departamentos_list as $dept) {
            $total_ofrendas = Movimiento::where('mes', $mes)
                ->where('anio', $anio)
                ->where('departamento', $dept)
                ->whereIn('categoria', ['Ofrenda de Culto', 'Ofrenda Especial'])
                ->sum('debe');
            
            if ($total_ofrendas > 0) {
                $ofrendas_por_departamento[$dept] = $total_ofrendas;
            }
        }

        // Obtener otros ingresos (que NO sean diezmos ni ofrendas de culto/especiales)
        // Incluye: Vianda y otras ganancias/ingresos
        $otros_ingresos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->where('debe', '>', 0)
            ->whereNotIn('categoria', ['Diezmo', 'Ofrenda de Culto', 'Ofrenda Especial'])
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        // Obtener todos los egresos (gastos)
        $egresos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->where('haber', '>', 0)
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        $haber_total = $egresos->sum('haber');

        // Calcular total ingresos
        $total_ingresos = $diezmos_consejo + collect($ofrendas_por_departamento)->sum() + $otros_ingresos->sum('debe');

        $meses = range(1, 12);
        $anios = range(now()->year - 5, now()->year + 1);

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('movimientos.libro', compact(
            'mes', 'anio', 'saldo_anterior', 'diezmos_consejo', 'ofrendas_por_departamento',
            'otros_ingresos', 'egresos', 'haber_total', 'total_ingresos', 'meses', 'anios', 'nombres_meses'
        ));
    }

    // Reporte de Ingresos - SIN FILTRO DE DEPARTAMENTO (todos)
    public function reporteIngresos(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);

        // TODOS los ingresos de TODOS los departamentos
        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->whereIn('categoria', Movimiento::CATEGORIAS_INGRESO)
            ->where('debe', '>', 0)
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        $debe_total = $movimientos->sum('debe');
        
        // Saldo anterior general (sin departamento)
        $saldo_anterior = 250.00;

        $meses = range(1, 12);
        $anios = range(now()->year - 5, now()->year + 1);

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('movimientos.reportes.ingresos', compact(
            'movimientos', 'mes', 'anio', 'saldo_anterior', 'debe_total',
            'meses', 'anios', 'nombres_meses'
        ));
    }

    // Reporte de Egresos - SIN FILTRO DE DEPARTAMENTO (todos)
    public function reporteEgresos(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);

        // TODOS los egresos de TODOS los departamentos
        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->whereIn('categoria', Movimiento::CATEGORIAS_EGRESO)
            ->where('haber', '>', 0)
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        $haber_total = $movimientos->sum('haber');
        
        // Saldo anterior general
        $saldo_anterior = 250.00;

        $meses = range(1, 12);
        $anios = range(now()->year - 5, now()->year + 1);

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('movimientos.reportes.egresos', compact(
            'movimientos', 'mes', 'anio', 'saldo_anterior', 'haber_total',
            'meses', 'anios', 'nombres_meses'
        ));
    }

    // Reporte de Diezmos - SOLO CONSEJO LOCAL (sin filtro de departamento en vista)
    public function reporteDiezmos(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        
        // SOLO Consejo Local
        $departamento = 'Consejo Local';

        $saldo_anterior = Movimiento::obtenerSaldoAnteriorPorDepartamento($mes, $anio, $departamento);

        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->where('departamento', $departamento)
            ->where('categoria', 'Diezmo')
            ->orderBy('fecha', 'asc')
            ->get();

        $debe_total = $movimientos->sum('debe');

        $meses = range(1, 12);
        $anios = range(now()->year - 5, now()->year + 1);

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('movimientos.reportes.diezmos', compact(
            'movimientos', 'mes', 'anio', 'departamento', 'saldo_anterior', 'debe_total',
            'meses', 'anios', 'nombres_meses'
        ));
    }

    // Reporte de Ofrendas - SIN FILTRO DE DEPARTAMENTO (todas las ofrendas)
    public function reporteOfrendas(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);

        // TODAS las ofrendas de TODOS los departamentos
        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->whereIn('categoria', ['Ofrenda de Culto', 'Ofrenda Especial', 'Vianda'])
            ->where('debe', '>', 0)
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        $debe_total = $movimientos->sum('debe');
        
        // Saldo anterior general
        $saldo_anterior = 250.00;

        $meses = range(1, 12);
        $anios = range(now()->year - 5, now()->year + 1);

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('movimientos.reportes.ofrendas', compact(
            'movimientos', 'mes', 'anio', 'saldo_anterior', 'debe_total',
            'meses', 'anios', 'nombres_meses'
        ));
    }
}
