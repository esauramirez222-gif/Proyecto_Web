<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Expediente Clínico') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Consulta y gestiona el historial médico de los pacientes.</p>
            </div>
            
            @role('Veterinario')
            <a href="{{ route('historiales.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2.5 px-5 rounded-lg shadow-sm transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Redactar Nueva Consulta
            </a>
            @endrole
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Fecha</th>
                                <th class="px-6 py-4">Paciente</th>
                                <th class="px-6 py-4">Doctor</th>
                                <th class="px-6 py-4">Diagnóstico</th>
                                <th class="px-6 py-4">Tratamiento</th>
                                <th class="px-6 py-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($historiales as $historial)
                                <tr class="hover:bg-slate-50 transition duration-150 group">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2 text-slate-700 font-medium">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ \Carbon\Carbon::parse($historial->fecha_consulta)->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap">
                                        {{ $historial->mascota->nombre }}
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-sky-50 text-sky-700 border border-sky-100">
                                            Dr. {{ $historial->veterinario->name }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4 text-slate-500 italic">
                                        "{{ Str::limit($historial->diagnostico, 40) }}"
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ Str::limit($historial->tratamiento_recetado, 40) }}
                                    </td>
                                    
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center items-center gap-2 opacity-80 group-hover:opacity-100 transition">
                                            
                                            <a href="{{ route('historiales.pdf', $historial) }}" target="_blank" class="flex items-center gap-1 px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 rounded-lg transition font-bold text-xs border border-emerald-100" title="Descargar Receta PDF">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l3-3m-3 3l-3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                PDF
                                            </a>

                                            @role('Veterinario')
                                            <a href="{{ route('historiales.edit', $historial) }}" class="p-1.5 text-sky-500 hover:bg-sky-50 rounded-md transition" title="Editar Expediente">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            @endrole

                                            @role('Administrador')
                                            <form action="{{ route('historiales.destroy', $historial) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar permanentemente este registro clínico?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-md transition" title="Eliminar Registro">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                            @endrole
                                            
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-16 h-16 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <h3 class="text-lg font-medium text-slate-800">No hay registros clínicos</h3>
                                            <p class="text-slate-500 text-sm mt-1">El historial médico general está vacío en este momento.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(isset($historiales) && method_exists($historiales, 'hasPages') && $historiales->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50 p-4">
                        {{ $historiales->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>