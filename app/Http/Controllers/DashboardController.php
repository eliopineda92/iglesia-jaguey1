<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Models\Gasto;
use App\Models\Ofrenda;
use App\Models\Diezmo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        // Totales del mes
        $total_ingresos = Ingreso::porMes($mes, $anio)->sum('monto');
        $total_gastos = Gasto::porMes($mes, $anio)->sum('monto');
        $total_ofrendas = Ofrenda::porMes($mes, $anio)->sum('monto');
        $total_diezmos = Diezmo::porMes($mes, $anio)->sum('total');

        $balance = $total_ingresos + $total_ofrendas + $total_diezmos - $total_gastos;

        // Datos para gráficos (últimos 12 meses)
        $meses_data = [];
        $meses_labels = [];

        for ($i = 11; $i >= 0; $i--) {
            $fecha = Carbon::now()->subMonths($i);
            $meses_labels[] = $fecha->format('M Y');
            
            $ingresos = Ingreso::porMes($fecha->month, $fecha->year)->sum('monto');
            $gastos = Gasto::porMes($fecha->month, $fecha->year)->sum('monto');
            $ofrendas = Ofrenda::porMes($fecha->month, $fecha->year)->sum('monto');
            $diezmos = Diezmo::porMes($fecha->month, $fecha->year)->sum('total');

            $meses_data[] = [
                'ingresos' => $ingresos,
                'gastos' => $gastos,
                'ofrendas' => $ofrendas,
                'diezmos' => $diezmos,
            ];
        }

        // Actividad reciente
        $actividad_reciente = [
            'ingresos' => Ingreso::with('creador')->latest()->limit(5)->get(),
            'gastos' => Gasto::with('creador')->latest()->limit(5)->get(),
        ];

        return view('dashboard', [
            'mes' => $mes,
            'anio' => $anio,
            'total_ingresos' => $total_ingresos,
            'total_gastos' => $total_gastos,
            'total_ofrendas' => $total_ofrendas,
            'total_diezmos' => $total_diezmos,
            'balance' => $balance,
            'meses_labels' => json_encode($meses_labels),
            'meses_data' => json_encode($meses_data),
            'actividad_reciente' => $actividad_reciente,
        ]);
    }
}
