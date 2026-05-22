<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'mascota_id', 
        'veterinario_id', 
        'fecha_hora', 
        'motivo', 
        'estado'
    ];

    // Relación: Una cita pertenece a una mascota
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    // Relación: Una cita es atendida por un veterinario (User)
    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }
}