<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodigoVerificacion extends Model
{
    /** @use HasFactory<\Database\Factories\CodigoVerificacionFactory> */
    use HasFactory;

    protected $table = 'codigoverificacion';

    public $timestamps = false;

    protected $fillable = [
        'idCliente',
        'Codigo',
        'FechaCaducidad'
    ];
}
