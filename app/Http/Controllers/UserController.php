<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Capturamos el filtro de rol desde la URL
        $rol = $request->get('rol'); 

        // Iniciamos la consulta base trayendo a todos los usuarios con sus roles
        $query = \App\Models\User::with('roles')->latest();

        // Si el administrador hizo clic en un filtro, aplicamos la condición
        if ($rol) {
            $query->role($rol);
        }

        // Obtenemos los resultados paginados (10 por página)
        $usuarios = $query->paginate(10);

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        // Solo permitimos dar de alta Veterinarios y Dueños desde este panel
        $roles = Role::whereIn('name', ['Veterinario', 'Dueño'])->get();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'exists:roles,name'],
        ]);

        // Crear el usuario base
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'turno' => $request->turno,
        ]);

        // Asignar el rol seleccionado mediante Spatie
        $user->assignRole($request->role);

        return redirect()->route('usuarios.index')
                         ->with('success', 'Usuario registrado correctamente en la plataforma.');
    }

    public function destroy(User $usuario)
    {
        // Regla de seguridad: El Administrador no puede eliminarse a sí mismo por accidente
        if (auth()->id() === $usuario->id) {
            return redirect()->route('usuarios.index')->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }

        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario dado de baja correctamente.');
    }
}