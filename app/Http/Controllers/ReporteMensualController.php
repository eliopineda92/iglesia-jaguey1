<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Models\Gasto;
use App\Models\Ofrenda;
use App\Models\Diezmo;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReporteMensualController extends Controller
{
    public function index(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        $ingresos = Ingreso::porMes($mes, $anio)->sum('monto');
        $gastos = Gasto::porMes($mes, $anio)->sum('monto');
        $ofrendas = Ofrenda::porMes($mes, $anio)->sum('monto');
        $diezmos = Diezmo::porMes($mes, $anio)->sum('total');

        $balance = $ingresos + $ofrendas + $diezmos - $gastos;

        return view('reportes.mensual', [
            'mes' => $mes,
            'anio' => $anio,
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'ofrendas' => $ofrendas,
            'diezmos' => $diezmos,
            'balance' => $balance,
        ]);
    }

    public function print(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        $movimientos = collect();

        Ingreso::porMes($mes, $anio)->get()->each(function($ingreso) use ($movimientos) {
            $movimientos->push([
                'fecha' => $ingreso->fecha,
                'descripcion' => $ingreso->descripcion,
                'debe' => $ingreso->monto,
                'haber' => 0,
                'tipo' => 'ingreso'
            ]);
        });

        Gasto::porMes($mes, $anio)->get()->each(function($gasto) use ($movimientos) {
            $movimientos->push([
                'fecha' => $gasto->fecha,
                'descripcion' => $gasto->descripcion,
                'debe' => 0,
                'haber' => $gasto->monto,
                'tipo' => 'gasto'
            ]);
        });

        $movimientos = $movimientos->sortBy('fecha');

        $saldo_anterior = 0; // Aquí podrías obtener el saldo del mes anterior
        $saldo_actual = $saldo_anterior;
        $datos = [];

        foreach ($movimientos as $mov) {
            $saldo_actual += $mov['debe'] - $mov['haber'];
            $datos[] = array_merge($mov, ['saldo' => $saldo_actual]);
        }

        $total_debe = Ingreso::porMes($mes, $anio)->sum('monto');
        $total_haber = Gasto::porMes($mes, $anio)->sum('monto');

        return view('print.contabilidad', [
            'mes' => $mes,
            'anio' => $anio,
            'movimientos' => $datos,
            'total_debe' => $total_debe,
            'total_haber' => $total_haber,
            'saldo_final' => $saldo_actual,
        ]);
    }

    public function printIngresos(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        $ingresos = Ingreso::porMes($mes, $anio)->orderBy('fecha')->get();

        return view('print.ingresos', [
            'mes' => $mes,
            'anio' => $anio,
            'ingresos' => $ingresos,
            'total' => $ingresos->sum('monto'),
        ]);
    }

    public function printGastos(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        $gastos = Gasto::porMes($mes, $anio)->orderBy('fecha')->get();

        return view('print.gastos', [
            'mes' => $mes,
            'anio' => $anio,
            'gastos' => $gastos,
            'total' => $gastos->sum('monto'),
        ]);
    }

    public function printOfrendas(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        $ofrendas = Ofrenda::porMes($mes, $anio)->orderBy('fecha')->get();

        return view('print.ofrendas', [
            'mes' => $mes,
            'anio' => $anio,
            'ofrendas' => $ofrendas,
            'total' => $ofrendas->sum('monto'),
        ]);
    }

    public function printDiezmos(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        $diezmos = Diezmo::porMes($mes, $anio)->orderBy('fecha')->get();

        return view('print.diezmos', [
            'mes' => $mes,
            'anio' => $anio,
            'diezmos' => $diezmos,
            'total' => $diezmos->sum('total'),
        ]);
    }
}
