<x-guest-layout>
    <div class="min-h-screen w-full flex flex-col justify-between bg-slate-950 text-slate-100 font-sans relative overflow-x-hidden">

        <!-- Efectos de Fondo Luminosos -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Navbar Superior -->
        <nav aria-label="Navegación principal"
             class="relative z-10 w-full bg-slate-900/95 backdrop-blur-md border-b border-slate-800 shadow-xl shadow-black/40 text-slate-100">
            <div class="max-w-7xl mx-auto px-6 sm:px-10 py-3.5 flex flex-col lg:flex-row lg:flex-nowrap justify-between items-center gap-4">

                <!-- Marca / Identidad -->
                <a href="{{ route('admin.dashboard') }}"
                   class="group flex items-center gap-3 no-underline shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 rounded-xl">
                    <div class="w-9 h-9 bg-cyan-500 rounded-xl flex items-center justify-center text-slate-950 font-black text-base shadow-md shadow-cyan-500/20 group-hover:scale-105 group-hover:bg-cyan-400 transition-all duration-200">
                        S
                    </div>
                    <div class="flex flex-col leading-none">
                        <span class="text-lg font-black tracking-wider text-white">SIGER</span>
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-cyan-400 mt-0.5">Admin</span>
                    </div>
                </a>

                <!-- Navegación del Administrador -->
                <div class="flex flex-wrap lg:flex-nowrap items-center justify-center gap-1.5 text-xs sm:text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}"
                       class="{{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span>Panel General</span>
                    </a>

                    <a href="{{ route('users.index') }}"
                       class="{{ request()->routeIs('users.*') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        <span>Gestión Usuarios</span>
                    </a>

                    <a href="{{ route('admin.requirements.index') }}"
                       class="{{ request()->routeIs('admin.requirements.*') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                        </svg>
                        <span>Todos los Requerimientos</span>
                    </a>
                </div>

                <!-- Usuario + Rol y Cierre de Sesión -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('profile.edit') }}"
                       title="Ver y editar perfil"
                       class="{{ request()->routeIs('profile.*') ? 'border-cyan-500/60 text-cyan-400 bg-slate-800' : 'bg-slate-800/80 border-slate-700/60 hover:border-cyan-500/50 hover:bg-slate-800 text-slate-200 hover:text-cyan-400' }} inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl border transition-all duration-200 group no-underline shadow-sm whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/50 shrink-0"></span>
                        <span class="text-xs font-bold tracking-wide max-w-[150px] truncate">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-cyan-500/15 text-cyan-300 border border-cyan-500/30">
                            Admin
                        </span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"
                                class="bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white border border-red-500/30 hover:border-red-500 px-3.5 py-2 rounded-xl font-bold text-xs uppercase cursor-pointer transition-all duration-200 tracking-wider inline-flex items-center gap-1.5 whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                            <span>Cerrar Sesión</span>
                        </button>
                    </form>
                </div>

            </div>
        </nav>

        <!-- Contenido Principal -->
        <main class="relative z-10 max-w-7xl mx-auto px-6 sm:px-10 py-10 w-full flex-grow flex flex-col">

            <!-- Encabezado y Acción Principal -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4 pb-5 border-b border-slate-800/90">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold text-cyan-300 bg-cyan-950/70 border border-cyan-800/60 mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Control de Cuentas · SIGER
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Gestión Única de Usuarios</h1>
                    <p class="text-slate-400 text-sm mt-1">Administra los roles internos y accesos desde un solo panel dinámico.</p>
                </div>

                <button type="button" onclick="openCreateModal()" class="px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-emerald-500 hover:from-cyan-400 hover:to-emerald-400 text-slate-950 font-black text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-cyan-500/20 transition-all cursor-pointer shrink-0">
                    + Nuevo Usuario
                </button>
            </div>

            <!-- Notificaciones -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-xl text-sm font-semibold flex items-center gap-2">
                    <span>✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl text-sm font-semibold flex items-center gap-2">
                    <span>✕</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl text-sm">
                    <p class="font-bold mb-1">✕ Revisa los datos del formulario:</p>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Buscador -->
            <div class="mb-6">
                <form method="GET" action="{{ route('users.index') }}" class="flex flex-col sm:flex-row gap-2.5">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, correo o rol..."
                           class="w-full sm:w-80 px-4 py-2.5 bg-slate-900/90 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-cyan-500">
                    <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold uppercase tracking-wider rounded-xl border border-slate-700 cursor-pointer transition">
                        BUSCAR
                    </button>
                </form>
            </div>

            <!-- Tabla de Usuarios -->
            <div class="bg-slate-900/70 border border-slate-800/90 rounded-2xl overflow-hidden shadow-2xl shadow-black/40 backdrop-blur-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-950/85 text-slate-400 uppercase text-xs border-b border-slate-800">
                            <tr>
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Usuario</th>
                                <th class="px-6 py-4">Correo</th>
                                <th class="px-6 py-4">Rol</th>
                                <th class="px-6 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/70">
                            @forelse($users as $user)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-6 py-4 font-mono text-xs text-slate-500">#{{ $user->id }}</td>
                                    <td class="px-6 py-4 font-bold text-white">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-slate-400">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $roleLabels = [
                                                'admin' => 'Administrador',
                                                'leader' => 'Líder de Proyecto',
                                                'developer' => 'Desarrollador',
                                                'auxiliar_operativo' => 'Auxiliar Operativo',
                                            ];
                                            $currentRole = $user->role ?? 'auxiliar_operativo';
                                        @endphp
                                        <span class="px-2.5 py-1 text-xs font-bold uppercase rounded-lg border
                                            @if($currentRole === 'admin') bg-cyan-500/15 text-cyan-300 border-cyan-500/30
                                            @elseif($currentRole === 'leader') bg-teal-500/15 text-teal-300 border-teal-500/30
                                            @elseif($currentRole === 'developer') bg-emerald-500/15 text-emerald-300 border-emerald-500/30
                                            @elseif($currentRole === 'auxiliar_operativo') bg-sky-500/15 text-sky-300 border-sky-500/30
                                            @else bg-slate-800 text-slate-400 border-slate-700 @endif">
                                            {{ $roleLabels[$currentRole] ?? $currentRole }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                                        <button type="button" onclick='openEditModal(@json($user))' class="text-cyan-400 hover:text-cyan-300 font-bold text-xs uppercase cursor-pointer">
                                            Editar
                                        </button>

                                        @if(auth()->id() !== $user->id)
                                            <button type="button" onclick='openDeleteModal(@json($user))' class="text-red-400 hover:text-red-300 font-bold text-xs uppercase cursor-pointer">
                                                Eliminar
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">No se encontraron usuarios.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-800 bg-slate-950/40">
                    {{ $users->links() }}
                </div>
            </div>

        </main>

        <!-- Pie de página -->
        <footer class="relative z-10 text-center py-5 text-xs font-medium text-slate-500 border-t border-slate-800/80 bg-slate-950/80 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Módulo Administrativo.
        </footer>

        <!-- Modal CREAR USUARIO -->
        <div id="createModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 w-full max-w-md shadow-2xl relative">
                <h3 class="text-lg font-bold text-white mb-4">Crear Nuevo Usuario</h3>
                <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Nombre Completo</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Correo Electrónico</label>
                        <input type="email" name="email" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Rol</label>
                        <select name="role" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                            <option value="auxiliar_operativo">Auxiliar Operativo</option>
                            <option value="developer">Desarrollador</option>
                            <option value="leader">Líder de Proyecto</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Contraseña</label>
                        <input type="password" name="password" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                    </div>
                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-bold cursor-pointer">Cancelar</button>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-cyan-500 to-emerald-500 text-slate-950 rounded-xl text-xs font-black uppercase cursor-pointer">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal EDITAR USUARIO -->
        <div id="editModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 w-full max-w-md shadow-2xl relative">
                <h3 class="text-lg font-bold text-white mb-4">Editar Usuario</h3>
                <form id="editForm" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Nombre Completo</label>
                        <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Correo Electrónico</label>
                        <input type="email" id="edit_email" name="email" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Rol</label>
                        <select id="edit_role" name="role" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                            <option value="auxiliar_operativo">Auxiliar Operativo</option>
                            <option value="developer">Desarrollador</option>
                            <option value="leader">Líder de Proyecto</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Nueva Contraseña (Opcional)</label>
                        <input type="password" name="password" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Confirmar Nueva Contraseña</label>
                        <input type="password" name="password_confirmation" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:border-cyan-500">
                    </div>
                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-bold cursor-pointer">Cancelar</button>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-cyan-500 to-emerald-500 text-slate-950 rounded-xl text-xs font-black uppercase cursor-pointer">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal ELIMINAR USUARIO -->
        <div id="deleteModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 w-full max-w-sm shadow-2xl relative">
                <h3 class="text-lg font-bold text-white mb-2">¿Eliminar Usuario?</h3>
                <p class="text-xs text-slate-400 mb-6">Esta acción no se puede deshacer. Se eliminará a <span id="delete_name" class="font-bold text-white"></span>.</p>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeModal('deleteModal')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-bold cursor-pointer">Cancelar</button>
                        <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-400 text-white rounded-xl text-xs font-black uppercase cursor-pointer">Eliminar</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Scripts para Modales -->
    <script>
        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
        }

        function openEditModal(user) {
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_role').value = (user.role === 'client' || user.role === 'gestor_apoyo' || !user.role)
                ? 'auxiliar_operativo'
                : user.role;

            // Usamos la ruta base actual para evitar romper la URL de subcarpeta de Apache
            document.getElementById('editForm').action = `users/${user.id}`;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function openDeleteModal(user) {
            document.getElementById('delete_name').innerText = user.name;

            // Usamos la ruta base actual
            document.getElementById('deleteForm').action = `users/${user.id}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }
    </script>
</x-guest-layout>