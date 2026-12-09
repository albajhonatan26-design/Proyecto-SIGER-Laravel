<nav aria-label="Navegación principal"
     class="relative z-10 w-full bg-slate-900/95 backdrop-blur-md border-b border-slate-800 shadow-xl shadow-black/40 text-slate-100">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-3.5 flex flex-col lg:flex-row lg:flex-nowrap justify-between items-center gap-4">

        @php
            $homeUrl = route('dashboard');
            $isHomeActive = request()->routeIs('dashboard');

            if (auth()->check()) {
                if (auth()->user()->can('is-auxiliar-operativo')) {
                    $homeUrl = route('dashboard');
                    $isHomeActive = request()->routeIs('dashboard');
                } elseif (auth()->user()->can('is-leader')) {
                    $homeUrl = route('requirements.manage');
                    $isHomeActive = request()->routeIs('requirements.manage');
                } elseif (auth()->user()->can('is-developer')) {
                    $homeUrl = route('requirements.assigned');
                    $isHomeActive = request()->routeIs('requirements.assigned');
                } elseif (auth()->user()->can('is-admin')) {
                    $homeUrl = route('admin.dashboard');
                    $isHomeActive = request()->routeIs('admin.dashboard');
                }
            }
        @endphp

        <!-- Marca / Identidad (vuelve a la vista principal del rol) -->
        <a href="{{ $homeUrl }}"
           class="group flex items-center gap-3 no-underline shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 rounded-xl">
            <div class="w-9 h-9 bg-cyan-500 rounded-xl flex items-center justify-center text-slate-950 font-black text-base shadow-md shadow-cyan-500/20 group-hover:scale-105 group-hover:bg-cyan-400 transition-all duration-200">
                S
            </div>
            <div class="flex flex-col leading-none">
                <span class="text-lg font-black tracking-wider text-white">SIGER</span>
                <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-400 mt-0.5">Gestión</span>
            </div>
        </a>

        <!-- Centro: Inicio (visible en todas las vistas) + Navegación Contextual por Rol -->
        <div class="flex flex-wrap lg:flex-nowrap items-center justify-center gap-1.5 text-xs sm:text-sm font-medium">
            <a href="{{ $homeUrl }}"
               class="{{ $isHomeActive ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Inicio</span>
            </a>

            @can('is-auxiliar-operativo')
                <a href="{{ route('auxiliar.requirements.history') }}"
                   class="{{ request()->routeIs('auxiliar.requirements.history') || request()->routeIs('requirements.index') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                    </svg>
                    <span>Historial de Requerimientos</span>
                </a>

                <a href="{{ route('requirements.create') }}"
                   class="{{ request()->routeIs('requirements.create') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Crear Nuevo Requerimiento</span>
                </a>
            @endcan

            @can('is-developer')
                <a href="{{ route('requirements.assigned') }}"
                   class="{{ request()->routeIs('requirements.assigned') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                    </svg>
                    <span>Mis Asignaciones</span>
                </a>

                <a href="{{ route('developer.requirements.history') }}"
                   class="{{ request()->routeIs('developer.requirements.history') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Historial</span>
                </a>
            @endcan

            @can('is-leader')
                <a href="{{ route('requirements.manage') }}"
                   class="{{ request()->routeIs('requirements.manage') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span>Asignación de Requerimientos</span>
                </a>
            @endcan

            @can('is-admin')
                <a href="{{ route('users.index') }}"
                   class="{{ request()->routeIs('users.*') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    <span>Gestión Usuarios</span>
                </a>
            @endcan
        </div>

        <!-- Derecha: Perfil y Cierre de Sesión -->
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('profile.edit') }}"
               title="Ver y editar perfil"
               class="{{ request()->routeIs('profile.*') ? 'border-cyan-500/60 text-cyan-400 bg-slate-800' : 'bg-slate-800/80 border-slate-700/60 hover:border-cyan-500/50 hover:bg-slate-800 text-slate-200 hover:text-cyan-400' }} inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl border transition-all duration-200 group no-underline shadow-sm whitespace-nowrap">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/50 shrink-0"></span>
                <span class="text-xs font-bold tracking-wide max-w-[160px] truncate">
                    {{ Auth::user()->name }}
                </span>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-cyan-400 group-hover:rotate-45 transition-all duration-200 shrink-0"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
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