<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use Illuminate\Http\Request;

class ReporteWebController extends Controller
{
    // Web: Libro Contable
    public function libroContableWeb(Request $request)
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
        $departamentos = Movimiento::DEPARTAMENTOS;
        $ofrendas_por_departamento = [];
        
        foreach ($departamentos as $dept) {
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

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('reportes-web.libro-contable', compact(
            'mes', 'anio', 'saldo_anterior', 'diezmos_consejo', 'ofrendas_por_departamento',
            'otros_ingresos', 'egresos', 'haber_total', 'total_ingresos', 'nombres_meses'
        ));
    }

    // Web: Estado de Cuenta
    public function estadoCuentaWeb(Request $request)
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

        // Para Consejo Local: calcular 50% diezmos y total ofrendas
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

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('reportes-web.estado-cuenta', compact(
            'movimientos', 'mes', 'anio', 'departamento', 'saldo_anterior', 'debe_total', 'haber_total', 
            'diezmos_50_porciento', 'total_ofrendas_consejo', 'nombres_meses'
        ));
    }

    // Web: Ingresos
    public function ingresosWeb(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);

        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->whereIn('categoria', Movimiento::CATEGORIAS_INGRESO)
            ->where('debe', '>', 0)
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        $debe_total = $movimientos->sum('debe');
        $saldo_anterior = Movimiento::obtenerSaldoAnterior($mes, $anio);

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('reportes-web.ingresos', compact(
            'movimientos', 'mes', 'anio', 'saldo_anterior', 'debe_total', 'nombres_meses'
        ));
    }

    // Web: Egresos
    public function egresosWeb(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);

        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->whereIn('categoria', Movimiento::CATEGORIAS_EGRESO)
            ->where('haber', '>', 0)
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        $haber_total = $movimientos->sum('haber');
        $saldo_anterior = Movimiento::obtenerSaldoAnterior($mes, $anio);

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('reportes-web.egresos', compact(
            'movimientos', 'mes', 'anio', 'saldo_anterior', 'haber_total', 'nombres_meses'
        ));
    }

    // Web: Diezmos
    public function diezmosWeb(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        $departamento = 'Consejo Local';

        $saldo_anterior = Movimiento::obtenerSaldoAnteriorPorDepartamento($mes, $anio, $departamento);

        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->where('departamento', $departamento)
            ->where('categoria', 'Diezmo')
            ->orderBy('fecha', 'asc')
            ->get();

        $debe_total = $movimientos->sum('debe');

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('reportes-web.diezmos', compact(
            'movimientos', 'mes', 'anio', 'departamento', 'saldo_anterior', 'debe_total', 'nombres_meses'
        ));
    }

    // Web: Ofrendas
    public function ofrendasWeb(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);

        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->whereIn('categoria', ['Ofrenda de Culto', 'Ofrenda Especial', 'Vianda'])
            ->where('debe', '>', 0)
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        $debe_total = $movimientos->sum('debe');
        $saldo_anterior = Movimiento::obtenerSaldoAnterior($mes, $anio);

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('reportes-web.ofrendas', compact(
            'movimientos', 'mes', 'anio', 'saldo_anterior', 'debe_total', 'nombres_meses'
        ));
    }
}
