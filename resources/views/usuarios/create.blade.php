<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('usuarios.index') }}" class="p-2 text-slate-400 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition" title="Volver al control de usuarios">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Registrar Nuevo Usuario') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Crea una nueva cuenta de acceso y asigna un rol al sistema.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg shadow-sm mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-bold text-rose-800">Error en el registro:</h3>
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
                    <form method="POST" action="{{ route('usuarios.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Nombre Completo
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ej. Juan Pérez" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                        </div>

                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                Correo Electrónico
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="ejemplo@clinica.com" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                        </div>

                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 mb-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Rol del Sistema
                            </label>
                            <select name="role" id="role-select" required class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                                <option value="">-- Selecciona una categoría --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="turno-container" class="hidden transition-all duration-300">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Turno Asignado</label>
                            <select name="turno" class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                                <option value="Mañana">Mañana</option>
                                <option value="Tarde">Tarde</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Contraseña Temporal</label>
                                <input type="password" name="password" required class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Confirmar Contraseña</label>
                                <input type="password" name="password_confirmation" required class="w-full rounded-lg border-slate-200 text-slate-600 shadow-sm focus:border-teal-500 focus:ring-teal-500 transition">
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 space-x-4 border-t border-slate-100">
                            <a href="{{ route('usuarios.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition">Cancelar</a>
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-teal-600 border border-transparent rounded-lg font-bold text-sm text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                {{ __('Crear Cuenta') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('role-select').addEventListener('change', function() {
            const container = document.getElementById('turno-container');
            if (this.value === 'Veterinario') {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        });
    </script>
</x-app-layout>