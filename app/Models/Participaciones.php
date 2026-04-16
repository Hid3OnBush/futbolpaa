<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participaciones extends Model
{
    protected $table = 'participaciones';
    protected $fillable = ['id', 'fk_partido', 'fk_jugador', 'titular', 'minutos_entrada', 'minutos_salida'];
    public $timestamps = false;
    public function partido()
    {
        return $this->belongsTo(Partidos::class, 'fk_partido');
    }
    public function jugador()
    {
        return $this->belongsTo(Jugadore::class, 'fk_jugador');
    }
}
