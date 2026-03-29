<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diezmo extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha', 'nombre_miembro', 'dui', 'monto_semana_1', 'monto_semana_2',
        'monto_semana_3', 'monto_semana_4', 'total', 'departamento_id', 'created_by', 'notas'
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto_semana_1' => 'decimal:2',
        'monto_semana_2' => 'decimal:2',
        'monto_semana_3' => 'decimal:2',
        'monto_semana_4' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($diezmo) {
            $diezmo->total = $diezmo->monto_semana_1 + $diezmo->monto_semana_2 + 
                           $diezmo->monto_semana_3 + $diezmo->monto_semana_4;
        });

        static::updating(function ($diezmo) {
            $diezmo->total = $diezmo->monto_semana_1 + $diezmo->monto_semana_2 + 
                           $diezmo->monto_semana_3 + $diezmo->monto_semana_4;
        });
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePorMes($query, $mes, $anio)
    {
        return $query->whereMonth('fecha', $mes)->whereYear('fecha', $anio);
    }
}
