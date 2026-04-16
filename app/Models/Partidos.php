<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partidos extends Model
{
    use HasFactory;

    protected $table = 'partidos';

    protected $fillable = [
        'fecha',
        'fk_equipo_local',
        'fk_equipo_visitante',
        'fk_estadio',
        'clima_partido',
        'estado',
        'motivo_cancelacion'
    ];

    public $timestamps = false;

    public function equipoLocal()
    {
        return $this->belongsTo(Equipos::class, 'fk_equipo_local');
    }

    public function equipoVisitante()
    {
        return $this->belongsTo(Equipos::class, 'fk_equipo_visitante');
    }

    public function estadio()
    {
        return $this->belongsTo(Estadios::class, 'fk_estadio');
    }

    public function goles()
    {
        return $this->hasMany(Goles::class, 'fk_partido');
    }

    public function amonestaciones()
    {
        return $this->hasMany(Amonestaciones::class, 'fk_partido');
    }

    protected static function booted()
    {
        static::saving(function ($partido) {
            if ($partido->estado !== 'cancelado') {
                $partido->motivo_cancelacion = null;
            }
        });
    }
}