<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jugadores extends Model
{
    use HasFactory;

    protected $table = 'jugadores';

    protected $fillable = [
        'nombre',
        's_nombre',
        'ap_pat',
        'ap_mat',
        'genero',
        'fecha_nac',
        'nacionalidad',
        'puesto',
        'fk_equipo'
    ];

    public $timestamps = false;

    public function equipo()
    {
        return $this->belongsTo(Equipos::class, 'fk_equipo');
    }
}