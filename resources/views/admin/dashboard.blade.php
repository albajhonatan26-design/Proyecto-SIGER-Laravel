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
        <main class="relative z-10 max-w-7xl mx-auto px-6 sm:px-10 py-10 w-full flex-grow flex flex-col space-y-8">

            <!-- Encabezado -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-5 border-b border-slate-800/90">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold text-cyan-300 bg-cyan-950/70 border border-cyan-800/60 mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Control del Sistema · SIGER
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
                        Panel de <span class="bg-gradient-to-r from-cyan-400 to-emerald-400 bg-clip-text text-transparent">Administración</span>
                    </h1>
                    <p class="text-slate-400 text-sm mt-1">
                        Resumen general del estado del sistema y control de cuentas.
                    </p>
                </div>
            </div>

            <!-- Tarjetas de Métricas Globales -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-slate-900/70 backdrop-blur-xl border border-slate-800 hover:border-cyan-500/40 p-5 rounded-2xl shadow-xl shadow-black/30 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Usuarios</span>
                        <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                    </div>
                    <p class="text-3xl font-black text-white mt-2.5">{{ $totalUsers }}</p>
                    <span class="text-xs text-slate-400 mt-1 block">{{ $totalClients }} Clientes | {{ $totalDevelopers }} Devs</span>
                </div>

                <div class="bg-slate-900/70 backdrop-blur-xl border border-slate-800 hover:border-cyan-500/40 p-5 rounded-2xl shadow-xl shadow-black/30 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Requerimientos</span>
                        <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                    </div>
                    <p class="text-3xl font-black text-cyan-400 mt-2.5">{{ $totalRequirements }}</p>
                    <span class="text-xs text-slate-500 mt-1 block">Registrados en SIGER</span>
                </div>

                <div class="bg-slate-900/70 backdrop-blur-xl border border-slate-800 hover:border-amber-500/40 p-5 rounded-2xl shadow-xl shadow-black/30 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sin Asignar</span>
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    </div>
                    <p class="text-3xl font-black text-amber-400 mt-2.5">{{ $pendingRequirements }}</p>
                    <span class="text-xs text-slate-500 mt-1 block">Pendientes de asignación</span>
                </div>

                <div class="bg-slate-900/70 backdrop-blur-xl border border-slate-800 hover:border-emerald-500/40 p-5 rounded-2xl shadow-xl shadow-black/30 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Finalizados</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    </div>
                    <p class="text-3xl font-black text-emerald-400 mt-2.5">{{ $completedRequirements }}</p>
                    <span class="text-xs text-slate-500 mt-1 block">Completados con éxito</span>
                </div>
            </div>

            <!-- Sección de Acceso Rápido -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Gestión de Usuarios -->
                <div class="bg-slate-900/70 backdrop-blur-xl border border-slate-800/90 rounded-2xl p-6 shadow-xl shadow-black/30">
                    <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-800/80">
                        <h2 class="text-base font-bold text-white">Usuarios Recientes</h2>
                        <a href="{{ route('users.index') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 no-underline transition">Ver Todos →</a>
                    </div>
                    <div class="divide-y divide-slate-800/80">
                        @foreach ($recentUsers as $user)
                            <div class="py-3 flex justify-between items-center gap-3 text-xs hover:bg-slate-800/30 px-2 rounded-lg transition">
                                <div class="min-w-0">
                                    <p class="font-semibold text-white truncate">{{ $user->name }}</p>
                                    <p class="text-slate-400 truncate">{{ $user->email }}</p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-800 border border-cyan-500/30 text-cyan-300 font-bold uppercase text-[10px] shrink-0">
                                    {{ $user->role ?? 'Cliente' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Histórico Reciente de Requerimientos -->
                <div class="bg-slate-900/70 backdrop-blur-xl border border-slate-800/90 rounded-2xl p-6 shadow-xl shadow-black/30">
                    <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-800/80">
                        <h2 class="text-base font-bold text-white">Actividad Reciente</h2>
                        <a href="{{ route('admin.requirements.index') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 no-underline transition">Ver Histórico →</a>
                    </div>
                    <div class="divide-y divide-slate-800/80">
                        @foreach ($recentRequirements as $req)
                            <div class="py-3 flex justify-between items-center gap-3 text-xs hover:bg-slate-800/30 px-2 rounded-lg transition">
                                <div class="min-w-0">
                                    <p class="font-semibold text-white truncate">{{ \Illuminate\Support\Str::limit($req->Descripcion, 38) }}</p>
                                    <p class="text-slate-400 truncate">Creado por: {{ $req->client->name ?? 'N/A' }}</p>
                                </div>
                                <span class="text-slate-400 font-mono text-[11px] shrink-0">{{ $req->FechaCreacion }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </main>

        <footer class="relative z-10 text-center py-5 text-xs font-medium text-slate-500 border-t border-slate-800/80 bg-slate-950/80 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Módulo Administrativo.
        </footer>
    </div>
</x-guest-layout>