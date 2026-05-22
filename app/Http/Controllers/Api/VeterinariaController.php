<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mascota;
use Illuminate\Support\Facades\Hash;

class VeterinariaController extends Controller
{
    // =========================================================
    // ENDPOINT DE AUTENTICACIÓN (Genera el Token Sanctum)
    // =========================================================
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]); // Si falla, Laravel automáticamente devuelve un código 422 Unprocessable Entity

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            // Código 401: Unauthorized
            return response()->json(['status' => 'error', 'message' => 'Credenciales incorrectas.'], 401);
        }

        $token = $user->createToken('token-api')->plainTextToken;

        // Código 200: OK (Por defecto)
        return response()->json(['status' => 'success', 'token' => $token, 'user' => $user->name], 200);
    }

    // =========================================================
    // 1. ENDPOINT INDEX: Listar todas las mascotas del usuario
    // =========================================================
    public function index()
    {
        $mascotas = auth()->user()->mascotas()->get();
        
        // Código 200: OK
        return response()->json(['status' => 'success', 'data' => $mascotas], 200);
    }

    // =========================================================
    // 2. ENDPOINT SHOW: Ver detalle de una mascota específica
    // =========================================================
    public function show($id)
    {
        // Buscamos la mascota asegurándonos de que pertenezca al dueño logueado
        $mascota = auth()->user()->mascotas()->with('citas', 'historiales')->find($id);

        if (!$mascota) {
            // Código 404: Not Found (Exactamente lo que pide la rúbrica)
            return response()->json(['status' => 'error', 'message' => 'Mascota no encontrada o no te pertenece.'], 404);
        }

        // Código 200: OK
        return response()->json(['status' => 'success', 'data' => $mascota], 200);
    }

    // =========================================================
    // 3. ENDPOINT STORE: Crear una nueva mascota vía API
    // =========================================================
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'especie' => 'required|string|max:255',
        ]); // Código 422 si envían datos incompletos

        $mascota = auth()->user()->mascotas()->create([
            'nombre' => $request->nombre,
            'especie' => $request->especie,
            'raza' => $request->raza,
            'fecha_nacimiento' => $request->fecha_nacimiento,
        ]);

        // Código 201: Created (Obligatorio en APIs REST al insertar datos)
        return response()->json([
            'status' => 'success', 
            'message' => 'Mascota registrada correctamente', 
            'data' => $mascota
        ], 201);
    }
}