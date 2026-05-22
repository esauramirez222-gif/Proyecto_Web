<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\HistorialClinicoController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function (Illuminate\Http\Request $request) {
    $user = auth()->user();

    // 1. REDIRECCIÓN INTELIGENTE PARA ROLES NO ADMINISTRATIVOS
    if (!$user->hasRole('Administrador')) {
        // Si es veterinario, lo mandamos a ver su agenda de citas
        if ($user->hasRole('Veterinario')) {
            return redirect()->route('citas.index');
        }
        // Si es dueño (o cualquier otro), lo mandamos a ver sus mascotas
        return redirect()->route('mascotas.index');
    }

    // 2. LÓGICA EXCLUSIVA PARA EL ADMINISTRADOR (Tu código actual)
    $turno = $request->get('turno');
    
    $query = \App\Models\User::role('Veterinario');
    if ($turno) {
        $query->where('turno', $turno);
    }
    $veterinarios = $query->get();

    $mascotasPorEspecie = \App\Models\Mascota::selectRaw('especie, count(*) as total')
        ->groupBy('especie')
        ->pluck('total', 'especie')
        ->toArray();

    $citasRaw = \App\Models\Cita::selectRaw('MONTH(fecha_hora) as mes, count(*) as total')
        ->whereYear('fecha_hora', date('Y'))
        ->groupBy('mes')
        ->pluck('total', 'mes')
        ->toArray();

    $citasPorMes = [];
    $nombresMeses = [1=>'Ene', 2=>'Feb', 3=>'Mar', 4=>'Abr', 5=>'May', 6=>'Jun', 7=>'Jul', 8=>'Ago', 9=>'Sep', 10=>'Oct', 11=>'Nov', 12=>'Dic'];
    foreach ($nombresMeses as $num => $nombre) {
        $citasPorMes[$nombre] = $citasRaw[$num] ?? 0;
    }
    
    return view('dashboard', compact('veterinarios', 'mascotasPorEspecie', 'citasPorMes'));
    
})->middleware(['auth', 'verified'])->name('dashboard');

// RUTAS DE PERFIL DE USUARIO (COMPARTIDAS POR TODOS)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/mascotas/{mascota}', [MascotaController::class, 'destroy'])->name('mascotas.destroy');
});

// =====================================================================
// GRUPO GLOBAL AUTENTICADO: Acceso base para los 3 roles del ecosistema
// =====================================================================
Route::middleware(['auth', 'role:Administrador|Veterinario|Dueño'])->group(function () {
    
    // Ruta auxiliar para la lógica del calendario
    Route::get('/citas/horarios-disponibles', [CitaController::class, 'horariosDisponibles'])->name('citas.horarios');
    
    // Módulos principales (Las restricciones de "quién puede crear o borrar" están dentro de cada controlador)
    Route::resource('mascotas', MascotaController::class);
    Route::resource('citas', CitaController::class);
    Route::resource('historiales', HistorialClinicoController::class);
    Route::get('/historiales/{historiale}/pdf', [HistorialClinicoController::class, 'downloadPdf'])->name('historiales.pdf');
});

// =====================================================================
// PANEL DE CONTROL MAESTRO: Exclusivo para el Administrador / Recepción
// =====================================================================
Route::middleware(['auth', 'role:Administrador'])->group(function () {
    
    // Gestión de personal: Asignar turnos a los veterinarios
    Route::patch('/veterinarios/{user}/turno', [ProfileController::class, 'updateTurno'])->name('veterinarios.updateTurno');
    Route::resource('usuarios', App\Http\Controllers\UserController::class);
    
});

require __DIR__.'/auth.php';