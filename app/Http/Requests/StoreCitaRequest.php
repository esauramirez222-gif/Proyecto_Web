<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCitaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mascota_id' => 'required|exists:mascotas,id',
            'veterinario_id' => 'required|exists:users,id',
            'fecha' => [
                'required',
                'date',
                'after_or_equal:today',
                // ¡Magia aquí! Creamos una regla personalizada en el momento
                function ($attribute, $value, $fail) {
                    $mascotaId = $this->input('mascota_id');
                    
                    // Si tenemos mascota y fecha, buscamos en la base de datos
                    if ($mascotaId && $value) {
                        $citaExistente = \App\Models\Cita::where('mascota_id', $mascotaId)
                            ->whereDate('fecha_hora', $value) // whereDate ignora la hora, solo compara el día (Y-m-d)
                            ->exists();

                        if ($citaExistente) {
                            $fail('Esta mascota ya tiene una cita agendada para este día. Por favor elige una fecha distinta.');
                        }
                    }
                },
            ],
            'hora' => 'required|date_format:H:i',
            'motivo' => 'required|string|max:255',
        ];
    }
}
