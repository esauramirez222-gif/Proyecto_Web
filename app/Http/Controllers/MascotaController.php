<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Http\Requests\StoreMascotaRequest;
use App\Http\Requests\UpdateMascotaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MascotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('Administrador')) {
            // El Administrador ve el padrón completo de mascotas de la clínica
            $mascotas = \App\Models\Mascota::with('dueno')->latest()->paginate(10);
        } elseif ($user->hasRole('Veterinario')) {
            // El Veterinario ve únicamente a los pacientes que tienen o tuvieron cita con él
            $mascotas = \App\Models\Mascota::whereHas('citas', function($query) use ($user) {
                $query->where('veterinario_id', $user->id);
            })->with('dueno')->latest()->paginate(10);
        } else {
            // El Dueño ve únicamente a sus propios animales registrados
            $mascotas = \App\Models\Mascota::where('user_id', $user->id)->latest()->paginate(10);
        }

        return view('mascotas.index', compact('mascotas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mascotas.create');
    }

    public function store(StoreMascotaRequest $request)
    {
        // El FormRequest ya validó los datos automáticamente.
        // Solo necesitamos inyectarle el ID del usuario logueado antes de guardar.
        
        $data = $request->validated();
        $data['user_id'] = Auth::id(); // Asignamos la mascota al dueño actual

        Mascota::create($data);

        // Redirigimos al index con un mensaje de éxito (que luego mostraremos)
        return redirect()->route('mascotas.index')
                         ->with('success', '¡Mascota registrada correctamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mascota $mascota)
    {
        //
    }

   public static function middleware(): array
    {
        return [
            // El veterinario queda excluido de la creación, edición y eliminación de perfiles de mascotas
            new Middleware('role:Administrador|Dueño', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mascota $mascota)
    {
        return view('mascotas.edit', compact('mascota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMascotaRequest $request, Mascota $mascota)
    {
        $mascota->update($request->validated());

        return redirect()->route('mascotas.index')
                         ->with('success', '¡Mascota actualizada correctamente!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mascota $mascota)
    {
        $mascota->delete();
        // Es vital redirigir a una ruta de listado, no intentar cargar una vista
        return redirect()->route('mascotas.index')->with('success', 'Mascota eliminada');
    }
}
