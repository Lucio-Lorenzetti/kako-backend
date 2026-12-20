<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha',
        'hora',
        'ajuste_minutos',
        'estado',
        'reservado_manualmente',
        'precio',
        'sena',
        'cancha',
        'retenido_hasta',
        'retenido_por',
    ];

    protected $casts = [
        'retenido_hasta' => 'datetime',
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function usuarios()
    {
        return $this->hasManyThrough(User::class, Reserva::class, 'turno_id', 'id', 'id', 'user_id');
    }
}