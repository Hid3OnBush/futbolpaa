<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Equipos; // 👈 importante

class Directivos extends Model
{
    use HasFactory;

    protected $table = 'directivos';

    protected $fillable = [
        'nombre',
        'puesto',
        'telefono',
        'correo',
        'fk_equipo'
    ];

    // 👉 Laravel usa timestamps por defecto, esto es opcional
    public $timestamps = true;

    // Relación con equipo
    public function equipo()
    {
        return $this->belongsTo(Equipos::class, 'fk_equipo');
    }
}