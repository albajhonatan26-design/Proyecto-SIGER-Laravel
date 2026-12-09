<!-- VISTA del Auxiliar Operativo - Propuesta 4 (Full-Stack Engineering) -->
<x-guest-layout>
    @php
        $currentUser = Auth::user();
        $userRequirements = isset($recentRequirements)
            ? collect($recentRequirements)
            : (class_exists(\App\Models\Requirement::class)
                ? \App\Models\Requirement::where('Idusers', Auth::id())->latest('FechaCreacion')->take(5)->get()
                : collect());

        $totalRegistrados = $requirementsCount
            ?? (class_exists(\App\Models\Requirement::class)
                ? \App\Models\Requirement::where('Idusers', Auth::id())->count()
                : $userRequirements->count());

        $altaPrioridadCount = $highPriorityCount
            ?? $userRequirements->where('Prioridad', 'Alta')->count();

        $correosLista = collect($incomingEmails ?? []);
        $correosCount = $correosLista->count();
        $gmailConectado = !empty($currentUser?->gmail_refresh_token);
    @endphp

    <div class="min-h-screen w-full flex flex-col justify-between bg-slate-950 text-slate-100 font-sans relative overflow-x-hidden">

        <!-- Efectos de Fondo Luminosos (Glows) -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Navbar Superior (Intacto) -->
        <nav aria-label="Navegación principal"
             class="relative z-10 w-full bg-slate-900/95 backdrop-blur-md border-b border-slate-800 shadow-xl shadow-black/40 text-slate-100">
            <div class="max-w-7xl mx-auto px-6 sm:px-10 py-3.5 flex flex-col lg:flex-row lg:flex-nowrap justify-between items-center gap-4">

                <!-- Marca / Identidad -->
                <a href="{{ route('dashboard') }}"
                   class="group flex items-center gap-3 no-underline shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 rounded-xl">
                    <div class="w-9 h-9 bg-cyan-500 rounded-xl flex items-center justify-center text-slate-950 font-black text-base shadow-md shadow-cyan-500/20 group-hover:scale-105 group-hover:bg-cyan-400 transition-all duration-200">
                        S
                    </div>
                    <div class="flex flex-col leading-none">
                        <span class="text-lg font-black tracking-wider text-white">SIGER</span>
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-400 mt-0.5">Gestión</span>
                    </div>
                </a>

                <!-- Navegación del Auxiliar Operativo -->
                <div class="flex flex-wrap lg:flex-nowrap items-center justify-center gap-1.5 text-xs sm:text-sm font-medium">
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span>Inicio</span>
                    </a>

                    <a href="{{ Route::has('auxiliar.requirements.history') ? route('auxiliar.requirements.history') : (Route::has('requirements.index') ? route('requirements.index') : url('/auxiliar-operativo/history')) }}"
                       class="{{ request()->routeIs('auxiliar.requirements.history') || request()->routeIs('requirements.index') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                        </svg>
                        <span>Historial de Requerimientos</span>
                    </a>

                    <a href="{{ Route::has('requirements.create') ? route('requirements.create') : url('/requirements/create') }}"
                       class="{{ request()->routeIs('requirements.create') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Crear Nuevo Requerimiento</span>
                    </a>
                </div>

                <!-- Usuario + Rol y Cierre de Sesión -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('profile.edit') }}"
                       title="Ver y editar perfil"
                       class="{{ request()->routeIs('profile.*') ? 'border-cyan-500/60 text-cyan-400 bg-slate-800' : 'bg-slate-800/80 border-slate-700/60 hover:border-cyan-500/50 hover:bg-slate-800 text-slate-200 hover:text-cyan-400' }} inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl border transition-all duration-200 group no-underline shadow-sm whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/50 shrink-0"></span>
                        <span class="text-xs font-bold tracking-wide max-w-[150px] truncate">
                            {{ $currentUser->name }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-cyan-500/15 text-cyan-300 border border-cyan-500/30">
                            Auxiliar Operativo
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
        <main class="relative z-10 max-w-7xl mx-auto px-6 sm:px-10 py-9 w-full flex-grow space-y-6">

            @if (session('success'))
                <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-5 py-3.5 rounded-2xl font-semibold text-sm backdrop-blur-md">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Header Superior: Contexto + Único CTA Principal -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-slate-800/90">
                <div>
                    <div class="inline-flex items-center gap-2 text-[11px] font-mono uppercase tracking-widest text-cyan-400 mb-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>siger.workspace / auxiliar-operativo</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                        {{ $currentUser->name }}
                    </h1>
                </div>

                <a href="{{ Route::has('requirements.create') ? route('requirements.create') : url('/requirements/create') }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-500 to-emerald-500 hover:from-cyan-400 hover:to-emerald-400 text-slate-950 text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl shadow-md shadow-cyan-500/15 transition no-underline self-start sm:self-auto">
                    <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Nuevo requerimiento</span>
                </a>
            </header>

            <!-- Barra Única de Telemetría (Sin exceso de cajas) -->
            <section aria-label="Resumen operativo"
                     class="bg-slate-900/65 border border-slate-800/90 rounded-2xl divide-y sm:divide-y-0 sm:divide-x divide-slate-800/90 grid grid-cols-1 sm:grid-cols-3">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-mono uppercase tracking-wider text-slate-400">Registrados</span>
                        <p class="text-2xl font-black text-white mt-0.5">{{ $totalRegistrados }}</p>
                    </div>
                    <span class="text-xs font-mono text-cyan-400">{{ $altaPrioridadCount }} alta</span>
                </div>

                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-mono uppercase tracking-wider text-slate-400">Inbox Gmail</span>
                        <p class="text-2xl font-black text-white mt-0.5">{{ $correosCount }}</p>
                    </div>
                    <span class="text-xs font-mono {{ $gmailConectado ? 'text-emerald-400' : 'text-slate-500' }}">
                        {{ $gmailConectado ? 'sync:ok' : 'sync:off' }}
                    </span>
                </div>

                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-mono uppercase tracking-wider text-slate-400">Canales</span>
                        <p class="text-xs font-semibold text-slate-200 mt-1.5">Correo · WhatsApp · Teléfono</p>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                </div>
            </section>

            <!-- Bento Grid: Requerimientos Registrados + Correos Entrantes -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- Requerimientos Registrados -->
                <section aria-label="Requerimientos registrados"
                         class="lg:col-span-7 bg-slate-900/65 border border-slate-800/90 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-800/90 flex items-center justify-between">
                        <h2 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-200">
                            Requerimientos registrados
                        </h2>
                        <a href="{{ Route::has('auxiliar.requirements.history') ? route('auxiliar.requirements.history') : (Route::has('requirements.index') ? route('requirements.index') : url('/auxiliar-operativo/history')) }}"
                           class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 no-underline transition">
                            Historial →
                        </a>
                    </div>

                    <div class="divide-y divide-slate-800/70">
                        @forelse ($userRequirements as $req)
                            @php
                                $idReq = $req->IdRequerimiento ?? $req->id ?? '-';
                                $empresa = $req->empresaDependencia ?? ($req->EmpresaDependencia ?? 'Dependencia');
                                $medio = $req->medioRecepcion ?? ($req->MedioRecepcion ?? 'Canal');
                                $prioridad = $req->Prioridad ?? 'Media';
                                $descripcion = $req->Descripcion ?? '';
                                $fecha = $req->FechaCreacion ?? (optional($req->created_at)->format('Y-m-d') ?? '');
                            @endphp
                            <div class="px-6 py-4 hover:bg-slate-800/35 transition flex items-start justify-between gap-4">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="font-mono font-bold text-cyan-400">#{{ $idReq }}</span>
                                        <span class="font-bold text-white truncate">{{ $empresa }}</span>
                                        <span class="text-[11px] font-mono text-slate-400 px-1.5 py-0.5 rounded bg-slate-800/90 border border-slate-700/60">
                                            {{ $medio }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-400 line-clamp-1">{{ $descripcion }}</p>
                                </div>

                                <div class="text-right shrink-0 space-y-1">
                                    @if ($prioridad === 'Alta')
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-rose-500/15 text-rose-300 border border-rose-500/30">ALTA</span>
                                    @elseif ($prioridad === 'Baja')
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">BAJA</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">MEDIA</span>
                                    @endif
                                    <p class="text-[11px] font-mono text-slate-500">{{ $fecha }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center text-xs font-mono text-slate-400">
                                Sin registros recientes para este usuario.
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- Correos que han llegado -->
                <section aria-label="Correos entrantes"
                         class="lg:col-span-5 bg-slate-900/65 border border-slate-800/90 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-800/90 flex items-center justify-between gap-2">
                        <h2 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-200">
                            Correos entrantes
                        </h2>
                        <span class="text-[11px] font-mono text-emerald-400 truncate max-w-[180px]">
                            {{ $gmailConectado ? $currentUser->gmail_email : 'no_account' }}
                        </span>
                    </div>

                    <div class="divide-y divide-slate-800/70 max-h-[380px] overflow-y-auto">
                        @if (!$gmailConectado)
                            <div class="px-6 py-9 text-center space-y-2.5">
                                <p class="text-xs text-slate-400">Cuenta de Gmail no vinculada en la sesión actual.</p>
                                <a href="{{ Route::has('gmail.auth') ? route('gmail.auth') : url('/gmail/auth') }}"
                                   class="inline-block text-xs font-mono font-bold text-cyan-400 hover:text-cyan-300 underline">
                                    conectar_gmail()
                                </a>
                            </div>
                        @else
                            @forelse ($correosLista->take(5) as $mail)
                                <div class="px-6 py-3.5 hover:bg-slate-800/35 transition space-y-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-mono font-bold text-cyan-300 truncate">{{ $mail['email'] ?? 'sender@mail' }}</span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                                    </div>
                                    <p class="text-xs font-bold text-white line-clamp-1">{{ $mail['subject'] ?? '(Sin asunto)' }}</p>
                                    <p class="text-[11px] text-slate-400 line-clamp-1">{{ $mail['body'] ?? '' }}</p>
                                </div>
                            @empty
                                <div class="px-6 py-9 text-center text-xs font-mono text-slate-400">
                                    Bandeja vacía o sin mensajes recientes.
                                </div>
                            @endforelse
                        @endif
                    </div>
                </section>

            </div>

        </main>

        <!-- Pie de página -->
        <footer class="relative z-10 text-center py-5 text-xs font-medium text-slate-500 border-t border-slate-800/80 bg-slate-950/80 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Todos los derechos reservados.
        </footer>

    </div>
</x-guest-layout>