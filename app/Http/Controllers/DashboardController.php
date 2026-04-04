<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        // Totales del mes actual
        $movimientos_mes = Movimiento::where('mes', $mes)
            ->where('anio', $anio)
            ->get();

        $total_ingresos = $movimientos_mes->sum('debe');
        $total_egresos = $movimientos_mes->sum('haber');
        $balance = $total_ingresos - $total_egresos;

        // Datos para gráficos (últimos 12 meses)
        $meses_data = [];
        $meses_labels = [];

        for ($i = 11; $i >= 0; $i--) {
            $fecha = Carbon::now()->subMonths($i);
            $meses_labels[] = $fecha->format('M Y');
            
            $movimientos = Movimiento::where('mes', $fecha->month)
                ->where('anio', $fecha->year)
                ->get();

            $meses_data[] = [
                'ingresos' => $movimientos->sum('debe'),
                'egresos' => $movimientos->sum('haber'),
            ];
        }

        // Movimientos recientes
        $movimientos_recientes = Movimiento::latest()
            ->limit(10)
            ->get();

        // Resumen por departamento
        $departamentos = Movimiento::DEPARTAMENTOS;
        $resumen_departamentos = [];

        foreach ($departamentos as $depto) {
            $depto_movimientos = Movimiento::where('departamento', $depto)
                ->where('mes', $mes)
                ->where('anio', $anio)
                ->get();

            $resumen_departamentos[$depto] = [
                'ingresos' => $depto_movimientos->sum('debe'),
                'egresos' => $depto_movimientos->sum('haber'),
                'saldo' => $depto_movimientos->sum('debe') - $depto_movimientos->sum('haber'),
            ];
        }

        return view('dashboard', [
            'mes' => $mes,
            'anio' => $anio,
            'total_ingresos' => $total_ingresos,
            'total_egresos' => $total_egresos,
            'balance' => $balance,
            'meses_labels' => json_encode($meses_labels),
            'meses_data' => json_encode($meses_data),
            'movimientos_recientes' => $movimientos_recientes,
            'resumen_departamentos' => $resumen_departamentos,
            'departamentos' => $departamentos,
        ]);
    }
}
