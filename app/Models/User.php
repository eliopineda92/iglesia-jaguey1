<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'rol', 'activo'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'activo' => 'boolean',
    ];

    public function ingresos()
    {
        return $this->hasMany(Ingreso::class, 'created_by');
    }

    public function gastos()
    {
        return $this->hasMany(Gasto::class, 'created_by');
    }

    public function ofrendas()
    {
        return $this->hasMany(Ofrenda::class, 'created_by');
    }

    public function diezmos()
    {
        return $this->hasMany(Diezmo::class, 'created_by');
    }

    public function esAdmin()
    {
        return $this->rol === 'admin';
    }

    public function esTesorero()
    {
        return $this->rol === 'tesorero';
    }
}
