<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialClinico extends Model
{
    use HasFactory;

    // Nota: El nombre de la tabla por defecto sería 'historial_clinicos', 
    // lo cual está bien porque así lo definimos en la migración.
    
    protected $fillable = [
        'mascota_id', 
        'veterinario_id', 
        'temperatura', 
        'diagnostico', 
        'tratamiento_recetado', 
        'fecha_consulta'
    ];

    // Relación: Un historial pertenece a una mascota
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    // Relación: Un historial es elaborado por un veterinario
    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }
}