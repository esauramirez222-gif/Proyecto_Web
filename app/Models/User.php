<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'turno'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    // ------------------------------------------------------------------------
    // RELACIONES
    // ------------------------------------------------------------------------

    // Relación: Un usuario (dueño) tiene muchas mascotas
    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class);
    }

    // Relación: Un usuario (veterinario) atiende muchas citas
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'veterinario_id');
    }

    // Relación: Un usuario (veterinario) elabora muchos historiales clínicos
    public function historialesClinicos(): HasMany
    {
        return $this->hasMany(HistorialClinico::class, 'veterinario_id');
    }
}