<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'saldo_inicial', 'activo'];

    protected $casts = [
        'saldo_inicial' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function ingresos()
    {
        return $this->hasMany(Ingreso::class);
    }

    public function gastos()
    {
        return $this->hasMany(Gasto::class);
    }

    public function ofrendas()
    {
        return $this->hasMany(Ofrenda::class);
    }

    public function diezmos()
    {
        return $this->hasMany(Diezmo::class);
    }

    public function saldoActual()
    {
        $ingresos = $this->ingresos()->sum('monto');
        $gastos = $this->gastos()->sum('monto');
        return $this->saldo_inicial + $ingresos - $gastos;
    }
}
