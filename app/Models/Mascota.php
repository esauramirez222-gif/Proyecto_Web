<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'especie',
        'raza',
        'user_id',
    ];

    // Relación que ya tenías: Una mascota pertenece a un dueño
    public function dueno()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ¡LO QUE FALTABA! Relación: Una mascota tiene muchas citas
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    // También le enseñamos que una mascota tiene muchos expedientes clínicos
    public function historiales()
    {
        return $this->hasMany(HistorialClinico::class);
    }
}