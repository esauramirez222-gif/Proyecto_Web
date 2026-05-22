<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Control de Citas Médicas') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Administra la agenda de consultas de la clínica.</p>
            </div>
            
            @role('Dueño')
            <a href="{{ route('citas.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2.5 px-5 rounded-lg shadow-sm transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                Agendar Nueva Cita
            </a>
            @endrole
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="flex gap-2">
                <a href="{{ route('citas.index') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition {{ !request()->get('estado') ? 'bg-slate-800 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    Todas
                </a>
                <a href="{{ route('citas.index', ['estado' => 'pendiente']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition {{ request()->get('estado') == 'pendiente' ? 'bg-amber-500 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    Pendientes
                </a>
                <a href="{{ route('citas.index', ['estado' => 'confirmada']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition {{ request()->get('estado') == 'confirmada' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    Confirmadas
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-200">
                            <tr>
                                <th scope="col" class="px-6 py-4">Fecha y Hora</th>
                                <th scope="col" class="px-6 py-4">Mascota</th>
                                <th scope="col" class="px-6 py-4">Motivo</th>
                                <th scope="col" class="px-6 py-4">Estado</th>
                                
                                @role('Veterinario')
                                    <th scope="col" class="px-6 py-4 text-center">Acciones</th>
                                @endrole
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($citas as $cita)
                                <tr class="hover:bg-slate-50 transition duration-150 group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="p-2 bg-slate-100 rounded-lg text-slate-500">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($cita->fecha_hora)->format('d/m/Y') }}</p>
                                                <p class="text-xs font-medium text-slate-500">{{ \Carbon\Carbon::parse($cita->fecha_hora)->format('h:i A') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-slate-800">{{ $cita->mascota->nombre }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $cita->motivo }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full shadow-sm 
                                            {{ $cita->estado == 'pendiente' ? 'bg-amber-100 text-amber-700' : '' }}
                                            {{ $cita->estado == 'confirmada' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                            {{ $cita->estado == 'cancelada' ? 'bg-rose-100 text-rose-700' : '' }}">
                                            {{ ucfirst($cita->estado) }}
                                        </span>
                                    </td>
                                    
                                    @role('Veterinario')
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center items-center gap-3">
                                            @if($cita->estado === 'pendiente')
                                                <form action="{{ route('citas.update', $cita) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="estado" value="confirmada">
                                                    <button type="submit" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Confirmar Cita">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <div class="p-2 text-slate-300 cursor-not-allowed">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                </div>
                                            @endif
                                            
                                            @if($cita->estado !== 'confirmada')
                                                <form action="{{ route('citas.destroy', $cita) }}" method="POST" onsubmit="return confirm('¿Estás seguro de cancelar y eliminar esta cita?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition" title="Eliminar Cita">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <div class="p-2 text-slate-300 cursor-not-allowed" title="No se puede cancelar cita confirmada">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    @endrole
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->hasRole('Veterinario') ? '5' : '4' }}" class="px-6 py-12 text-center text-slate-500">
                                        No hay citas programadas para este filtro.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($citas->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50 p-4">
                        {{ $citas->appends(['estado' => request()->get('estado')])->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>