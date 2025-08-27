<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'Empresas';
    protected $primaryKey = 'nit';
    public $incrementing = false; // nit no es autoincremental
    protected $keyType = 'string';

    protected $fillable = [
        'nit',
        'nombre',
        'direccion',
        'telefono',
        'estado',
    ];

    protected $attributes = [
        'estado' => 'Activo',
    ];
}
