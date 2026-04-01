<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'activo'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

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
        return $this->hasRole('admin');
    }

    public function esTesorero()
    {
        return $this->hasRole('tesorero');
    }
}