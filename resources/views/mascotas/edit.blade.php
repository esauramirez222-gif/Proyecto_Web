<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('mascotas.index') }}" class="p-2 text-slate-400 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition" title="Volver al directorio">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Editar Mascota:') }} <span class="text-teal-600">{{ $mascota->nombre }}</span>
                </h2>
                <p class="text-sm text-slate-500 mt-1">Actualiza la información del paciente. Algunos campos son exclusivos del personal médico.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                
                <div class="h-2 w-full bg-gradient-to-r from-teal-500 to-sky-500"></div>

                <div class="p-8">
                    <form method="POST" action="{{ route('mascotas.update', $mascota) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                Nombre del Paciente
                            </label>
                            <input type="text" name="nombre" value="{{ old('nombre', $mascota->nombre) }}" required class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-xl border border-slate-100">
                            
                            <div>
                                <label class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    Especie
                                </label>
                                <input type="text" name="especie" value="{{ old('especie', $mascota->especie) }}" required 
                                    @role('Dueño') 
                                        readonly class="w-full rounded-lg border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed shadow-sm focus:ring-0" 
                                    @else 
                                        class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition" 
                                    @endrole>
                            </div>

                            <div>
                                <label class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                    Raza <span class="text-xs text-slate-400 font-normal">(Opcional)</span>
                                </label>
                                <input type="text" name="raza" value="{{ old('raza', $mascota->raza) }}" 
                                    @role('Dueño') 
                                        readonly class="w-full rounded-lg border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed shadow-sm focus:ring-0" 
                                    @else 
                                        class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition" 
                                    @endrole>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <label class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    Fecha de Nacimiento <span class="text-xs text-slate-400 font-normal">(Opcional)</span>
                                </label>
                                <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $mascota->fecha_nacimiento) }}" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                            </div>

                            <div>
                                <label class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                                    Peso Actual <span class="text-xs text-slate-400 font-normal">(Opcional)</span>
                                </label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="peso" value="{{ old('peso', $mascota->peso) }}" 
                                        @role('Dueño') 
                                            readonly class="w-full rounded-lg border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed shadow-sm focus:ring-0 pl-4 pr-12" 
                                        @else 
                                            class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition pl-4 pr-12" 
                                        @endrole>
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <span class="text-slate-400 font-medium text-sm">kg</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="flex items-center justify-end pt-6 space-x-4 border-t border-slate-100">
                            <a href="{{ route('mascotas.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition">
                                {{ __('Cancelar') }}
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-teal-600 border border-transparent rounded-lg font-bold text-sm text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                {{ __('Actualizar Mascota') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>