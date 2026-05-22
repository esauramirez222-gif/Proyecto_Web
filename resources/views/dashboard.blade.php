<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Panel de Control') }}
            </h2>
            <span class="px-4 py-2 bg-teal-50 text-teal-700 text-sm font-semibold rounded-lg border border-teal-100">
                Sistema Veterinario
            </span>
        </div>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-l-4 border-l-teal-600 hover:shadow-md transition-shadow">
                    <p class="text-sm font-medium text-slate-500 mb-1">Personal Registrado</p>
                    <h3 class="text-3xl font-bold text-slate-800">12</h3>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-l-4 border-l-sky-500 hover:shadow-md transition-shadow">
                    <p class="text-sm font-medium text-slate-500 mb-1">Pacientes (Mascotas)</p>
                    <h3 class="text-3xl font-bold text-slate-800">258</h3>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-l-4 border-l-amber-500 hover:shadow-md transition-shadow">
                    <p class="text-sm font-medium text-slate-500 mb-1">Citas Programadas (Hoy)</p>
                    <h3 class="text-3xl font-bold text-slate-800">14</h3>
                </div>
            </div>

            @role('Administrador')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow flex flex-col items-center">
                    <h3 class="text-lg font-bold mb-6 text-slate-800 w-full text-left border-b border-slate-100 pb-3">
                        Distribución de Pacientes
                    </h3>
                    <div class="w-3/4 relative">
                        <canvas id="graficaMascotas"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow flex flex-col items-center">
                    <h3 class="text-lg font-bold mb-6 text-slate-800 w-full text-left border-b border-slate-100 pb-3">
                        Flujo de Consultas (Este Año)
                    </h3>
                    <div class="w-full relative">
                        <canvas id="graficaCitas"></canvas>
                    </div>
                </div>

            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow mt-6">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Gestión de Turnos del Personal Médico</h3>
                </div>
                
                <div class="px-6 py-4 flex gap-2 border-b border-slate-50 bg-slate-50/50">
                    <a href="{{ route('dashboard') }}" 
                       class="px-4 py-1.5 text-sm font-bold rounded-lg transition {{ !request('turno') ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                        Todos
                    </a>
                    <a href="{{ route('dashboard', ['turno' => 'Mañana']) }}" 
                       class="px-4 py-1.5 text-sm font-bold rounded-lg transition {{ request('turno') == 'Mañana' ? 'bg-sky-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                        Turno Mañana
                    </a>
                    <a href="{{ route('dashboard', ['turno' => 'Tarde']) }}" 
                       class="px-4 py-1.5 text-sm font-bold rounded-lg transition {{ request('turno') == 'Tarde' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                        Turno Tarde
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4">Doctor</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Turno Asignado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($veterinarios as $vet)
                                <tr class="hover:bg-slate-50 transition duration-150">
                                    <td class="px-6 py-4 font-bold text-slate-800">{{ $vet->name }}</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $vet->email }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full shadow-sm
                                            {{ strtolower($vet->turno) == 'mañana' ? 'bg-sky-100 text-sky-700' : '' }}
                                            {{ strtolower($vet->turno) == 'tarde' ? 'bg-amber-100 text-amber-700' : '' }}
                                            {{ !$vet->turno ? 'bg-slate-100 text-slate-600' : '' }}">
                                            {{ $vet->turno ? ucfirst($vet->turno) : 'Sin asignar' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-slate-500 bg-slate-50">
                                        No hay personal médico registrado para este filtro.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const mascotasData = {!! json_encode($mascotasPorEspecie ?? []) !!};
                    const citasData = {!! json_encode($citasPorMes ?? []) !!};

                    // 1. DIBUJAR GRÁFICA DE DONUT (Mascotas)
                    new Chart(document.getElementById('graficaMascotas').getContext('2d'), {
                        type: 'doughnut',
                        data: {
                            labels: Object.keys(mascotasData),
                            datasets: [{
                                data: Object.values(mascotasData),
                                backgroundColor: ['#0d9488', '#0284c7', '#f59e0b', '#64748b', '#0f766e'],
                                hoverOffset: 4,
                                borderWidth: 0
                            }]
                        },
                        options: { 
                            plugins: { 
                                legend: { position: 'bottom', labels: { color: '#475569', font: { family: 'Inter' } } } 
                            },
                            cutout: '70%'
                        }
                    });

                    // 2. DIBUJAR GRÁFICA DE BARRAS (Citas por Mes)
                    new Chart(document.getElementById('graficaCitas').getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: Object.keys(citasData),
                            datasets: [{
                                label: 'Citas Registradas',
                                data: Object.values(citasData),
                                backgroundColor: '#0d9488',
                                borderRadius: 6,
                                barThickness: 32 // Ajuste para que las barras se vean bien
                            }]
                        },
                        options: { 
                            scales: { 
                                y: { 
                                    beginAtZero: true, 
                                    ticks: { stepSize: 1, color: '#64748b' },
                                    grid: { color: '#f1f5f9' }
                                },
                                x: {
                                    ticks: { color: '#64748b' },
                                    grid: { display: false }
                                }
                            },
                            plugins: { legend: { display: false } }
                        }
                    });
                });
            </script>
            @endrole

        </div>
    </div>
</x-app-layout>