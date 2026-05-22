<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('citas.index') }}" class="p-2 text-slate-400 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition" title="Volver a la agenda">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Agendar Nueva Cita Médica') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Completa los datos para reservar un espacio en la agenda.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                
                <div class="h-2 w-full bg-gradient-to-r from-teal-500 to-sky-500"></div>

                <div class="p-8">
                    <form method="POST" action="{{ route('citas.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <label for="mascota_id" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    Selecciona tu Mascota
                                </label>
                                <select name="mascota_id" id="mascota_id" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                                    <option value="">-- Elige una mascota --</option>
                                    @foreach ($mascotas as $mascota)
                                        <option value="{{ $mascota->id }}" {{ old('mascota_id') == $mascota->id ? 'selected' : '' }}>
                                            {{ $mascota->nombre }} ({{ $mascota->especie }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('mascota_id') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="veterinario_id" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    Veterinario a cargo
                                </label>
                                <select name="veterinario_id" id="veterinario_id" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                                    <option value="">-- Elige un veterinario --</option>
                                    @foreach ($veterinarios as $vet)
                                        <option value="{{ $vet->id }}" {{ old('veterinario_id') == $vet->id ? 'selected' : '' }}>
                                            Dr(a). {{ $vet->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('veterinario_id') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                            </div>

                        </div>

                        <hr class="border-slate-100">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-xl border border-slate-100">
                            
                            <div>
                                <label for="fecha" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    Día de la consulta
                                </label>
                                <input type="date" name="fecha" id="fecha" value="{{ old('fecha') }}" min="{{ date('Y-m-d') }}" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                                @error('fecha') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="hora" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Hora disponible
                                </label>
                                <select name="hora" id="hora" disabled class="w-full rounded-lg border-slate-200 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-slate-50 text-slate-500 transition-all duration-300">
                                    <option value="">-- Primero elige fecha y doctor --</option>
                                </select>
                                @error('hora') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                            </div>

                        </div>

                        <div>
                            <label for="motivo" class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Motivo de la Cita
                            </label>
                            <textarea name="motivo" id="motivo" rows="3" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition" placeholder="Ej. Revisión general, vacunas, malestar estomacal...">{{ old('motivo') }}</textarea>
                            @error('motivo') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-end pt-6 space-x-4 border-t border-slate-100">
                            <a href="{{ route('citas.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition">
                                {{ __('Cancelar') }}
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-teal-600 border border-transparent rounded-lg font-bold text-sm text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ __('Confirmar Cita') }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const vetSelect = document.getElementById('veterinario_id');
            const fechaInput = document.getElementById('fecha');
            const horaSelect = document.getElementById('hora');

            function fetchHorarios() {
                const vetId = vetSelect.value;
                const fecha = fechaInput.value;

                if (vetId && fecha) {
                    horaSelect.innerHTML = '<option value="">Buscando disponibilidad...</option>';
                    horaSelect.disabled = true;
                    // Cambio de bg-gray-50 a bg-slate-50
                    horaSelect.classList.add('bg-slate-50', 'text-slate-500'); 
                    horaSelect.classList.remove('text-slate-800');

                    // Llamada AJAX al controlador
                    fetch(`/citas/horarios-disponibles?veterinario_id=${vetId}&fecha=${fecha}`)
                        .then(response => response.json())
                        .then(data => {
                            horaSelect.innerHTML = '<option value="">-- Elige una hora disponible --</option>';
                            horaSelect.classList.remove('bg-slate-50', 'text-slate-500');
                            horaSelect.classList.add('text-slate-800');
                            
                            if(data.length === 0) {
                                horaSelect.innerHTML = '<option value="">Sin disponibilidad para este día</option>';
                            } else {
                                data.forEach(hora => {
                                    horaSelect.innerHTML += `<option value="${hora}">${hora}</option>`;
                                });
                                horaSelect.disabled = false;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            horaSelect.innerHTML = '<option value="">Error al cargar horarios</option>';
                        });
                } else {
                    horaSelect.innerHTML = '<option value="">-- Primero elige fecha y doctor --</option>';
                    horaSelect.disabled = true;
                    horaSelect.classList.add('bg-slate-50', 'text-slate-500');
                    horaSelect.classList.remove('text-slate-800');
                }
            }

            vetSelect.addEventListener('change', fetchHorarios);
            fechaInput.addEventListener('change', fetchHorarios);

            if (vetSelect.value && fechaInput.value) {
                fetchHorarios();
            }
        });
    </script>
</x-app-layout>