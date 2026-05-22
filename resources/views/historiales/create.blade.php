<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('historiales.index') }}" class="p-2 text-slate-400 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition" title="Volver al directorio">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Registrar Nueva Consulta') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Añade un nuevo registro médico al expediente del paciente.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if ($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-bold text-rose-800">¡Oops! Revisa los siguientes campos:</h3>
                            <ul class="mt-2 text-sm text-rose-700 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                
                <div class="h-2 w-full bg-gradient-to-r from-teal-500 to-sky-500"></div>

                <div class="p-8">
                    <form method="POST" action="{{ route('historiales.store') }}" class="space-y-6">
                        @csrf

                        <div class="bg-slate-50 p-6 rounded-xl border border-slate-100">
                            <label for="mascota_id" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                Paciente (Mascota)
                            </label>
                            <select name="mascota_id" id="mascota_id" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                                <option value="">-- Elige un paciente --</option>
                                @foreach ($mascotas as $mascota)
                                    <option value="{{ $mascota->id }}" {{ old('mascota_id') == $mascota->id ? 'selected' : '' }}>
                                        {{ $mascota->nombre }} — Dueño: {{ $mascota->dueno->name ?? 'Sin dueño asignado' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <label for="fecha_consulta" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    Fecha de Consulta
                                </label>
                                <input type="date" name="fecha_consulta" id="fecha_consulta" value="{{ old('fecha_consulta', date('Y-m-d')) }}" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                            </div>
                            
                            <div>
                                <label for="temperatura" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v8l9-11h-7z"></path></svg>
                                    Temperatura (°C)
                                </label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="temperatura" id="temperatura" value="{{ old('temperatura') }}" placeholder="Ej. 38.5" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition pl-4 pr-12">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <span class="text-slate-400 font-medium text-sm">°C</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <hr class="border-slate-100">

                        <div class="space-y-6">
                            
                            <div>
                                <label for="diagnostico" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                    Diagnóstico
                                </label>
                                <textarea name="diagnostico" id="diagnostico" rows="4" placeholder="Describe los síntomas y estado clínico del paciente..." class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">{{ old('diagnostico') }}</textarea>
                            </div>

                            <div>
                                <label for="tratamiento_recetado" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                    Tratamiento Recetado
                                </label>
                                <textarea name="tratamiento_recetado" id="tratamiento_recetado" rows="4" placeholder="Medicamentos, dosis y duración del tratamiento..." class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">{{ old('tratamiento_recetado') }}</textarea>
                            </div>

                        </div>

                        <div class="flex items-center justify-end pt-6 space-x-4 border-t border-slate-100">
                            <a href="{{ route('historiales.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition">
                                {{ __('Cancelar') }}
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-teal-600 border border-transparent rounded-lg font-bold text-sm text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                {{ __('Guardar Expediente') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>