<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mascota;
use App\Models\Cita;
use App\Models\HistorialClinico;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX');

        // 1. DEFINICIÓN DE LOS 3 ROLES DEL SISTEMA
        $roleAdmin = Role::firstOrCreate(['name' => 'Administrador']);
        $roleVet = Role::firstOrCreate(['name' => 'Veterinario']);
        $roleDueno = Role::firstOrCreate(['name' => 'Dueño']);

        // 2. CUENTAS DE PRUEBA (Para la Demostración)
        // Administrador Maestro (Gerente / Recepción)
        $adminGlobal = User::updateOrCreate(
            ['email' => 'admin@clinica.com'],
            [
                'name' => 'Gerente de Operaciones',
                'password' => Hash::make('password'),
            ]
        )->assignRole($roleAdmin);

        // Veterinario Operativo
        $doctorPrincipal = User::updateOrCreate(
            ['email' => 'veterinario@clinica.com'],
            [
                'name' => 'Dr. Jaziel Lara',
                'password' => Hash::make('password'),
            ]
        )->assignRole($roleVet);

        // Dueño / Cliente VIP
        $clienteRegular = User::updateOrCreate(
            ['email' => 'cliente@clinica.com'],
            [
                'name' => 'Tony Stark',
                'password' => Hash::make('password'),
            ]
        )->assignRole($roleDueno);

        // 3. GENERACIÓN DE PERSONAL ADICIONAL
        $veterinarios = collect([$doctorPrincipal]);
        for ($i = 0; $i < 3; $i++) {
            $veterinarios->push(User::create([
                'name' => 'Dr. ' . $faker->lastName,
                'email' => "medico{$i}@clinica.com",
                'password' => Hash::make('password'),
            ])->assignRole($roleVet));
        }

        $duenos = collect([$clienteRegular]);
        for ($i = 0; $i < 10; $i++) {
            $duenos->push(User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('password'),
            ])->assignRole($roleDueno));
        }

        // 4. GENERACIÓN DE PACIENTES (MASCOTAS)
        $mascotas = collect([
            Mascota::create(['nombre' => 'Alfy', 'especie' => 'Perro', 'raza' => 'Golden Retriever', 'user_id' => $clienteRegular->id]),
            Mascota::create(['nombre' => 'Goose', 'especie' => 'Gato', 'raza' => 'Mestizo', 'user_id' => $clienteRegular->id]),
        ]);

        $especies = ['Perro', 'Gato', 'Conejo', 'Ave'];
        for ($i = 0; $i < 20; $i++) {
            $mascotas->push(Mascota::create([
                'nombre' => $faker->firstName,
                'especie' => $faker->randomElement($especies),
                'raza' => $faker->word,
                'user_id' => $duenos->random()->id,
            ]));
        }

        // 5. GENERACIÓN DE CITAS Y EXPEDIENTES
        $motivos = ['Chequeo General', 'Vacunación', 'Malestar Estomacal', 'Desparasitación'];
        
        for ($i = 0; $i < 40; $i++) {
            $fechaRandom = Carbon::now()->addDays(rand(-15, 15))->setTime(rand(9, 17), 0);
            
            $cita = Cita::create([
                'mascota_id' => $mascotas->random()->id,
                'veterinario_id' => $veterinarios->random()->id,
                'fecha_hora' => $fechaRandom,
                'motivo' => $faker->randomElement($motivos),
                'estado' => $fechaRandom->isPast() ? 'confirmada' : 'pendiente',
            ]);

            // Si la cita ya pasó, el veterinario le redacta su historial
            if ($fechaRandom->isPast()) {
                HistorialClinico::create([
                    'mascota_id' => $cita->mascota_id,
                    'veterinario_id' => $cita->veterinario_id,
                    'fecha_consulta' => $fechaRandom->format('Y-m-d'),
                    'temperatura' => $faker->randomFloat(1, 37.8, 39.2),
                    'diagnostico' => $faker->paragraph(1),
                    'tratamiento_recetado' => 'Administrar tratamiento analgésico cada 12 horas.',
                ]);
            }
        }
    }
}