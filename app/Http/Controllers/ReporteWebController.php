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

        $movimientos = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->orderBy('departamento', 'asc')
            ->orderBy('fecha', 'asc')
            ->get();

        $debe_total = $movimientos->sum('debe');
        $haber_total = $movimientos->sum('haber');
        $saldo_anterior = 250.00;

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('reportes-web.libro-contable', compact(
            'movimientos', 'mes', 'anio', 'saldo_anterior', 'debe_total', 'haber_total', 'nombres_meses'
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

        $nombres_meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return view('reportes-web.estado-cuenta', compact(
            'movimientos', 'mes', 'anio', 'departamento', 'saldo_anterior', 'debe_total', 'haber_total', 'nombres_meses'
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
        $saldo_anterior = 250.00;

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
        $saldo_anterior = 250.00;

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
        $saldo_anterior = 250.00;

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
