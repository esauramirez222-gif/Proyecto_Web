<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Directorio de Pacientes') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Gestiona los expedientes y registros de las mascotas.</p>
            </div>
            
            @role('Dueño')
            <a href="{{ route('mascotas.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2.5 px-5 rounded-lg shadow-sm transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Registrar Paciente
            </a>
            @endrole
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm">
                    <p class="text-emerald-700 font-medium text-sm">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Paciente</th>
                                <th class="px-6 py-4">Propietario</th>
                                <th class="px-6 py-4">Especie / Raza</th>
                                @role(['Dueño', 'Administrador'])
                                    <th class="px-6 py-4 text-center">Acciones</th>
                                @endrole
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($mascotas as $mascota)
                                <tr class="hover:bg-slate-50 transition duration-150 group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-lg">
                                                {{ substr($mascota->nombre, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-base">{{ $mascota->nombre }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-slate-700">{{ $mascota->dueno->name ?? 'No registrado' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-slate-100 text-slate-600">
                                            {{ ucfirst($mascota->especie) }}
                                        </span>
                                        <p class="text-xs text-slate-500 mt-1">{{ $mascota->raza ?? 'Mestizo' }}</p>
                                    </td>
                                    
                                    @role(['Dueño', 'Administrador'])
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            @role('Dueño')
                                                <a href="{{ route('mascotas.edit', $mascota) }}" class="p-2 text-sky-600 hover:bg-sky-50 rounded-lg transition" title="Editar">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </a>
                                            @endrole
                                            
                                            <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST" onsubmit="return confirm('¿Seguro?');" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition" title="Eliminar">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endrole
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-500">No hay pacientes registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>