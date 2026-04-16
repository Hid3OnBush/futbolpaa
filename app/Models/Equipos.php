<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipos extends Model
{
    use HasFactory;

    protected $table = 'equipos';
    protected $fillable = ['nombre', 'poblacion', 'logo', 'fk_estadio'];
    public $timestamps = false; // Deshabilitar timestamps ya que la tabla no los tiene

    public function estadio()
    {
        return $this->belongsTo(Estadios::class, 'fk_estadio');
    }

    public function jugadores()
    {
        return $this->hasMany(Jugadores::class, 'equipo_id');
    }
}
