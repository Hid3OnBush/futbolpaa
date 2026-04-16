<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Amonestaciones extends Model
{
    use HasFactory;

    protected $table = 'amonestaciones';

    protected $fillable = [
        'fk_partido',
        'fk_jugador',
        'tipo_tarjeta',
        'minuto',
        'motivo',
        'sancion'
    ];

    public $timestamps = false;

    public function partido()
    {
        return $this->belongsTo(Partidos::class, 'fk_partido');
    }

    public function jugador()
    {
        return $this->belongsTo(Jugadores::class, 'fk_jugador');
    }
}