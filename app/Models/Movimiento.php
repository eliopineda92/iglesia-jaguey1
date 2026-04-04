<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha', 'detalle', 'debe', 'haber', 'saldo',
        'tipo', 'categoria', 'departamento', 'mes', 'anio', 'created_by'
    ];

    protected $casts = [
        'fecha' => 'date',
        'debe' => 'decimal:2',
        'haber' => 'decimal:2',
        'saldo' => 'decimal:2',
    ];

    // Constantes de departamentos
    const DEPARTAMENTOS = [
        'Consejo Local',
        'Femenil',
        'Infantil',
        'Juvenil',
        'Construcción',
        'Beneficencia',
        'Evangelismo'
    ];

    // Constantes de categorías
    const CATEGORIAS = [
        'Diezmo',
        'Ofrenda de Culto',
        'Ofrenda Especial',
        'Vianda',
        'Gasto'
    ];

    // Categorías por tipo de movimiento
    const CATEGORIAS_INGRESO = [
        'Diezmo',
        'Ofrenda de Culto',
        'Ofrenda Especial',
        'Vianda'
    ];

    const CATEGORIAS_EGRESO = [
        'Gasto'
    ];

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopePorMes($query, $mes, $anio)
    {
        return $query->where('mes', $mes)->where('anio', $anio)->orderBy('fecha');
    }

    public function scopePorAnio($query, $anio)
    {
        return $query->where('anio', $anio)->orderBy('mes')->orderBy('fecha');
    }

    public function scopePorDepartamento($query, $departamento)
    {
        return $query->where('departamento', $departamento);
    }

    // Métodos útiles
    public static function obtenerSaldoAnterior($mes, $anio)
    {
        $mes_anterior = $mes - 1;
        $anio_anterior = $anio;

        if ($mes_anterior < 1) {
            $mes_anterior = 12;
            $anio_anterior = $anio - 1;
        }

        // Obtener el último movimiento de CADA departamento en el mes anterior
        // Esto suma todos los saldos finales de cada departamento
        $departamentos = self::DEPARTAMENTOS;
        $saldo_total = 0;

        foreach ($departamentos as $dept) {
            $ultimo_movimiento = self::where('mes', $mes_anterior)
                ->where('anio', $anio_anterior)
                ->where('departamento', $dept)
                ->orderBy('fecha', 'desc')
                ->orderBy('id', 'desc')
                ->first();
            
            if ($ultimo_movimiento) {
                $saldo_total += $ultimo_movimiento->saldo;
            }
        }

        return $saldo_total;
    }

    public static function obtenerSaldoAnteriorPorDepartamento($mes, $anio, $departamento)
    {
        $mes_anterior = $mes - 1;
        $anio_anterior = $anio;

        if ($mes_anterior < 1) {
            $mes_anterior = 12;
            $anio_anterior = $anio - 1;
        }

        // Obtener el último movimiento por fecha, y si hay varios en la misma fecha, el de mayor ID
        $ultimo_movimiento = self::where('mes', $mes_anterior)
            ->where('anio', $anio_anterior)
            ->where('departamento', $departamento)
            ->orderBy('fecha', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        return $ultimo_movimiento ? $ultimo_movimiento->saldo : 0;
    }

    public static function calcularSaldo($saldo_anterior, $debe, $haber)
    {
        return $saldo_anterior + $debe - $haber;
    }
}
