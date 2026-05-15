<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservas extends Model
{
    protected $fillable = [
        'cliente_id',
        'fecha_ingreso',
        'fecha_salida',
        'fecha_reserva',
        'estado',
        'tipo_glamping',
    ];

    // Relación con el modelo Cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
