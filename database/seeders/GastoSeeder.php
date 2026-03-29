<?php

namespace Database\Seeders;

use App\Models\Gasto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class GastoSeeder extends Seeder
{
    public function run(): void
    {
        $tesorero = User::where('rol', 'tesorero')->first();

        $gastos = [
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'PAGO DE ENERGIA ELECTRICA',
                'tipo' => 'servicios',
                'monto' => 15.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'VIATICOS POR ATENCION A LA IGLESIA',
                'tipo' => 'otro',
                'monto' => 30.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'AYUDA A HNO CARLOS PORTILLO',
                'tipo' => 'ayuda_social',
                'monto' => 15.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'INSUMOS DE LIMPIEZA',
                'tipo' => 'compras',
                'monto' => 17.50,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'COMPRA DE AGUA',
                'tipo' => 'compras',
                'monto' => 15.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => '50% DIEZMOS PARA GOBIERNO EJECUTIVO',
                'tipo' => 'otro',
                'monto' => 70.50,
                'created_by' => $tesorero->id,
                'departamento_id' => 5,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'OFRENDA PRO OBRERO',
                'tipo' => 'otro',
                'monto' => 20.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'AYUD APARA EL CEMENTERIO DE CATON JAGUEY',
                'tipo' => 'ayuda_social',
                'monto' => 50.35,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'GASTO DE DEPTO FEMENIL',
                'tipo' => 'otro',
                'monto' => 20.00,
                'created_by' => $tesorero->id,
                'departamento_id' => 2,
            ],
        ];

        foreach ($gastos as $gasto) {
            Gasto::create($gasto);
        }
    }
}
