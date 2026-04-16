<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goles extends Model
{
    use HasFactory;

    protected $table = 'goles';

    protected $fillable = [
        'fk_partido',
        'fk_jugador',
        'minuto',
        'tipo'
    ];

    // Relación con partido
    public function partido()
    {
        return $this->belongsTo(Partidos::class, 'fk_partido');
    }

    // Relación con jugador
    public function jugador()
    {
        return $this->belongsTo(Jugadores::class, 'fk_jugador');
    }
}