<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Control de Usuarios y Personal') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Administra los accesos y roles del sistema.</p>
            </div>
            
            <a href="{{ route('usuarios.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2.5 px-5 rounded-lg shadow-sm transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Registrar Nuevo Usuario
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg text-sm text-emerald-700 font-medium shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg text-sm text-rose-700 font-medium shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow">
                
                <div class="px-6 py-4 flex flex-wrap gap-2 border-b border-slate-50 bg-slate-50/50">
                    <a href="{{ route('usuarios.index') }}" 
                       class="px-4 py-1.5 text-sm font-bold rounded-lg transition {{ !request('rol') ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                        Todos
                    </a>
                    <a href="{{ route('usuarios.index', ['rol' => 'Administrador']) }}" 
                       class="px-4 py-1.5 text-sm font-bold rounded-lg transition {{ request('rol') == 'Administrador' ? 'bg-rose-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                        Administradores
                    </a>
                    <a href="{{ route('usuarios.index', ['rol' => 'Veterinario']) }}" 
                       class="px-4 py-1.5 text-sm font-bold rounded-lg transition {{ request('rol') == 'Veterinario' ? 'bg-sky-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                        Veterinarios
                    </a>
                    <a href="{{ route('usuarios.index', ['rol' => 'Dueño']) }}" 
                       class="px-4 py-1.5 text-sm font-bold rounded-lg transition {{ request('rol') == 'Dueño' ? 'bg-emerald-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                        Dueños
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Usuario</th>
                                <th class="px-6 py-4">Correo Electrónico</th>
                                <th class="px-6 py-4">Rol Asignado</th>
                                <th class="px-6 py-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($usuarios as $usuario)
                                <tr class="hover:bg-slate-50 transition duration-150 group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-sm">
                                                {{ substr($usuario->name, 0, 2) }}
                                            </div>
                                            <span class="font-bold text-slate-800">{{ $usuario->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">{{ $usuario->email }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full shadow-sm
                                            {{ $usuario->hasRole('Administrador') ? 'bg-rose-100 text-rose-700' : '' }}
                                            {{ $usuario->hasRole('Veterinario') ? 'bg-sky-100 text-sky-700' : '' }}
                                            {{ $usuario->hasRole('Dueño') ? 'bg-emerald-100 text-emerald-700' : '' }}">
                                            {{ $usuario->roles->first()->name ?? 'Sin Rol' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($usuario->id !== auth()->id())
                                            <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" onsubmit="return confirm('¿Dar de baja permanentemente a este usuario?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold text-xs uppercase hover:underline transition">
                                                    Dar de Baja
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Sesión activa</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="p-4 border-t border-slate-100 bg-slate-50">
                    {{ $usuarios->appends(['rol' => request('rol')])->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>