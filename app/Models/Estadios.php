<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estadios extends Model
{
    protected $table = 'estadios';
    protected $fillable = ['nombre', 'lugar', 'capacidad', 'clima'];
    public $timestamps = false;

    public function equipos()
    {
        return $this->hasMany(Equipos::class, 'fk_estadio');
    }
}
