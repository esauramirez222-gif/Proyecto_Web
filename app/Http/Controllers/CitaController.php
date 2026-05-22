<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mascota;
use App\Models\User;
use App\Events\CitaConfirmadaEvent;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $estado = $request->get('estado');

        if ($user->hasRole('Administrador')) {
            // Administrador: filtra por estado si existe
            $query = \App\Models\Cita::with(['mascota', 'veterinario']);
            if ($estado) { $query->where('estado', $estado); }
            $citas = $query->latest()->paginate(10);

        } elseif ($user->hasRole('Veterinario')) {
            // Veterinario: filtra por sus citas y estado
            $query = \App\Models\Cita::where('veterinario_id', $user->id)
                        ->with(['mascota', 'veterinario']);
            if ($estado) { $query->where('estado', $estado); }
            $citas = $query->latest()->paginate(10);

        } else {
            // Dueño: filtra por sus mascotas y estado
            $query = \App\Models\Cita::whereHas('mascota', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->with(['mascota', 'veterinario']);
            
            if ($estado) { $query->where('estado', $estado); }
            $citas = $query->latest()->paginate(10);
        }

        return view('citas.index', compact('citas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Obtenemos solo las mascotas de este dueño
        $mascotas = Mascota::where('user_id', $user->id)->get();
        
        // Usamos el poder de Spatie para traer solo a los usuarios que son Veterinarios
        $veterinarios = User::role('Veterinario')->get();

        return view('citas.create', compact('mascotas', 'veterinarios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCitaRequest $request)
    {
        $data = $request->validated();
        
        // Creamos la cita mapeando los datos manualmente para que la BD no se confunda
        Cita::create([
            'mascota_id' => $data['mascota_id'],
            'veterinario_id' => $data['veterinario_id'],
            'motivo' => $data['motivo'],
            'fecha_hora' => $data['fecha'] . ' ' . $data['hora'] . ':00',
            'estado' => 'pendiente', // Asignamos el estado por defecto
        ]);

        return redirect()->route('citas.index')
                         ->with('success', '¡Cita agendada correctamente!');
    }

    public function horariosDisponibles(Request $request)
    {
        $fecha = $request->fecha;
        $vetId = $request->veterinario_id;
        
        // Importante tener: use App\Models\User; en la parte superior
        $doctor = \App\Models\User::find($vetId);

        if (!$fecha || !$doctor) {
            return response()->json([]);
        }

        // Definimos los rangos según el turno que le asignamos en el dashboard
        if ($doctor->turno === 'mañana') {
            $horarioLaboral = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'];
        } elseif ($doctor->turno === 'tarde') {
            $horarioLaboral = ['14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00', '22:00'];
        } else {
            return response()->json([]); // Si el doctor aún no tiene turno, no da horarios
        }

        $citasOcupadas = Cita::whereDate('fecha_hora', $fecha)
            ->where('veterinario_id', $vetId)
            ->pluck('fecha_hora')
            ->map(function ($fechaHora) {
                return \Carbon\Carbon::parse($fechaHora)->format('H:i');
            })->toArray();

        $horasDisponibles = array_diff($horarioLaboral, $citasOcupadas);

        return response()->json(array_values($horasDisponibles));
    }

    /**
     * Display the specified resource.
     */
    public function show(Cita $cita)
    {
        //
    }

    public static function middleware(): array
    {
        return [
            // El dueño es el único habilitado para iniciar solicitudes de citas desde el formulario base
            new Middleware('role:Dueño', only: ['create', 'store']),
            // Solo el administrador o el veterinario asignado pueden dar de baja una cita del calendario
            new Middleware('role:Administrador|Veterinario', only: ['destroy']),
        ];
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cita $cita)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cita $cita)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,confirmada,cancelada',
        ]);

        // 1. Guardamos el estado que tenía la cita ANTES de actualizar
        $estadoAnterior = $cita->estado;

        // 2. Actualizamos el registro en la base de datos
        $cita->update([
            'estado' => $request->estado,
        ]);

        // 3. ¡EL DISPARO!: Si el estado cambió de 'pendiente' a 'confirmada', lanzamos el Evento
        if ($estadoAnterior !== 'confirmada' && $request->estado === 'confirmada') {
            event(new CitaConfirmadaEvent($cita));
        }

        return redirect()->route('citas.index')->with('success', 'Estado de la cita actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->back()->with('success', 'Cita eliminada del sistema.');
    }
}
