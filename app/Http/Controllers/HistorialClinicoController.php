<?php

namespace App\Http\Controllers;

use App\Models\HistorialClinico;
use App\Http\Requests\StoreHistorialClinicoRequest;
use App\Http\Requests\UpdateHistorialClinicoRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class HistorialClinicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('Administrador')) {
            // El Administrador tiene la vista global: ve TODOS los expedientes de la clínica
            $historiales = \App\Models\HistorialClinico::with(['mascota', 'veterinario'])->latest()->paginate(10);
        } elseif ($user->hasRole('Veterinario')) {
            // El Veterinario solo ve los expedientes de las consultas que él mismo atendió
            $historiales = \App\Models\HistorialClinico::where('veterinario_id', $user->id)
                ->with(['mascota', 'veterinario'])->latest()->paginate(10);
        } else {
            // El Dueño solo ve las recetas y consultas de sus propios animales
            $historiales = \App\Models\HistorialClinico::whereHas('mascota', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->with(['mascota', 'veterinario'])->latest()->paginate(10);
        }

        return view('historiales.index', compact('historiales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Traemos todas las mascotas para que el doctor elija a su paciente
        $mascotas = \App\Models\Mascota::all();
        return view('historiales.create', compact('mascotas'));
    }

    public function store(Request $request)
    {
        // Validamos usando tus campos exactos
        $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'fecha_consulta' => 'required|date',
            'temperatura' => 'nullable|numeric|min:30|max:45',
            'diagnostico' => 'required|string',
            'tratamiento_recetado' => 'required|string',
        ]);

        // Guardamos el registro, inyectando el ID del doctor actual
        HistorialClinico::create([
            'mascota_id' => $request->mascota_id,
            'veterinario_id' => auth()->id(),
            'fecha_consulta' => $request->fecha_consulta,
            'temperatura' => $request->temperatura,
            'diagnostico' => $request->diagnostico,
            'tratamiento_recetado' => $request->tratamiento_recetado,
        ]);

        return redirect()->route('historiales.index')
                         ->with('success', 'Expediente clínico guardado correctamente.');
    }

    public static function middleware(): array
    {
        return [
            // Bloquea creación y edición de historiales estrictamente al cuerpo médico
            new Middleware('role:Veterinario', only: ['create', 'store', 'edit', 'update']),
            // Solo el administrador general tiene la autoridad de purgar un registro médico
            new Middleware('role:Administrador', only: ['destroy']),
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(HistorialClinico $historialClinico)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(HistorialClinico $historiale)
    {
        // Ahora Laravel sí encuentra el registro correctamente
        $historialClinico = $historiale;
        $mascotas = \App\Models\Mascota::all();
        
        return view('historiales.edit', compact('historialClinico', 'mascotas'));
    }

    public function update(Request $request, HistorialClinico $historiale)
    {
        $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'fecha_consulta' => 'required|date',
            'temperatura' => 'nullable|numeric|min:30|max:45',
            'diagnostico' => 'required|string',
            'tratamiento_recetado' => 'required|string',
        ]);

        $historiale->update([
            'mascota_id' => $request->mascota_id,
            'fecha_consulta' => $request->fecha_consulta,
            'temperatura' => $request->temperatura,
            'diagnostico' => $request->diagnostico,
            'tratamiento_recetado' => $request->tratamiento_recetado,
        ]);

        return redirect()->route('historiales.index')
                         ->with('success', 'Expediente clínico actualizado correctamente.');
    }

    public function destroy(HistorialClinico $historiale)
    {
        $historiale->delete();

        return redirect()->route('historiales.index')
                         ->with('success', 'Registro clínico eliminado correctamente.');
    }

    public function downloadPdf(HistorialClinico $historiale)
    {
        $user = auth()->user();

        // CONTROL DE SEGURIDAD: El dueño solo puede descargar recetas de SUS mascotas
        if ($user->hasRole('Dueño') && $historiale->mascota->user_id !== $user->id) {
            abort(403, 'No tienes autorización para consultar este expediente clínico.');
        }

        // Cargamos la vista especial del PDF y le inyectamos los datos del expediente
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('historiales.pdf', compact('historiale'));
        
        // Retorna el archivo listo para descarga o previsualización
        return $pdf->stream('receta_medica_' . $historiale->mascota->nombre . '.pdf');
    }
}
