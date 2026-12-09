<!-- VISTA PARA EL DESARROLLADOR -->
<x-guest-layout>
    <div
        class="min-h-screen w-full flex flex-col justify-between bg-slate-950 text-slate-100 font-sans relative overflow-x-hidden">

        <!-- Efectos de Fondo Luminosos -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <!-- Navbar Superior -->
        <nav aria-label="Navegación principal"
             class="relative z-10 w-full bg-slate-900/95 backdrop-blur-md border-b border-slate-800 shadow-xl shadow-black/40 text-slate-100">
            <div class="max-w-7xl mx-auto px-6 sm:px-10 py-3.5 flex flex-col lg:flex-row lg:flex-nowrap justify-between items-center gap-4">

                <!-- Marca / Identidad -->
                <a href="{{ route('requirements.assigned') }}"
                   class="group flex items-center gap-3 no-underline shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 rounded-xl">
                    <div class="w-9 h-9 bg-cyan-500 rounded-xl flex items-center justify-center text-slate-950 font-black text-base shadow-md shadow-cyan-500/20 group-hover:scale-105 group-hover:bg-cyan-400 transition-all duration-200">
                        S
                    </div>
                    <div class="flex flex-col leading-none">
                        <span class="text-lg font-black tracking-wider text-white">SIGER</span>
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-cyan-400 mt-0.5">Dev</span>
                    </div>
                </a>

                <!-- Navegación del Desarrollador -->
                <div class="flex flex-wrap lg:flex-nowrap items-center justify-center gap-1.5 text-xs sm:text-sm font-medium">
                    <a href="{{ route('requirements.assigned') }}"
                       class="{{ request()->routeIs('requirements.assigned') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <span>Mis Asignaciones</span>
                    </a>

                    <a href="{{ route('developer.requirements.history') }}"
                       class="{{ request()->routeIs('developer.requirements.history') || request()->routeIs('requirements.history') ? 'bg-slate-800 text-cyan-400 border-cyan-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/80 border-transparent hover:border-slate-700/70' }} px-3.5 py-2 rounded-xl border transition-all duration-150 no-underline inline-flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-cyan-400/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Historial de Requerimientos</span>
                    </a>
                </div>

                <!-- Usuario + Rol y Cierre de Sesión -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ Route::has('profile.edit') ? route('profile.edit') : url('/profile') }}"
                       title="Ver y editar perfil"
                       class="{{ request()->routeIs('profile.*') ? 'border-cyan-500/60 text-cyan-400 bg-slate-800' : 'bg-slate-800/80 border-slate-700/60 hover:border-cyan-500/50 hover:bg-slate-800 text-slate-200 hover:text-cyan-400' }} inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl border transition-all duration-200 group no-underline shadow-sm whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/50 shrink-0"></span>
                        <span class="text-xs font-bold tracking-wide max-w-[150px] truncate">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-cyan-500/15 text-cyan-300 border border-cyan-500/30">
                            Desarrollador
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
        <main class="relative z-10 max-w-7xl mx-auto px-6 sm:px-10 py-10 w-full flex-grow flex flex-col space-y-7">

            @php
                $listaAsignaciones = collect($assignedRequirements ?? []);
                $totalTareas = $listaAsignaciones->count();
                $enProgresoTareas = $listaAsignaciones->filter(function ($item) {
                    return in_array($item->Estado ?? '', ['En Proceso', 'En Progreso'], true);
                })->count();
                $finalizadasTareas = $listaAsignaciones->filter(function ($item) {
                    return in_array($item->Estado ?? '', ['Finalizado', 'Completado', 'Resuelto'], true);
                })->count();
            @endphp

            <!-- Encabezado de la Sección -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-5 border-b border-slate-800/90">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold text-cyan-300 bg-cyan-950/70 border border-cyan-800/60 mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Área de Desarrollo · SIGER
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
                        Requerimientos <span class="bg-gradient-to-r from-cyan-400 to-emerald-400 bg-clip-text text-transparent">Asignados</span>
                    </h1>
                    <p class="text-slate-400 text-sm mt-1">
                        Revisa la empresa solicitante, descarga adjuntos y actualiza el avance de tus tareas.
                    </p>
                </div>

                <!-- Resumen Rápido -->
                <div class="flex items-center gap-3 text-xs font-mono shrink-0">
                    <div class="px-3.5 py-2 rounded-xl bg-slate-900/80 border border-slate-800 text-slate-300">
                        Asignados: <span class="font-bold text-white">{{ $totalTareas }}</span>
                    </div>
                    <div class="px-3.5 py-2 rounded-xl bg-slate-900/80 border border-slate-800 text-cyan-300">
                        En curso: <span class="font-bold">{{ $enProgresoTareas }}</span>
                    </div>
                    <div class="px-3.5 py-2 rounded-xl bg-slate-900/80 border border-slate-800 text-emerald-300">
                        Finalizados: <span class="font-bold">{{ $finalizadasTareas }}</span>
                    </div>
                </div>
            </div>

            <!-- Alerta de Notificación de Éxito -->
            @if (session('success'))
                <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-5 py-4 rounded-xl font-semibold text-sm backdrop-blur-md shadow-lg shadow-emerald-500/5">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Tabla de Tareas del Desarrollador con Profundidad Visual -->
            <div class="bg-gradient-to-b from-slate-900/95 to-slate-950/95 backdrop-blur-2xl border border-slate-800 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.65)] ring-1 ring-white/5 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-950 via-slate-900 to-slate-950 border-b border-slate-800 text-[11px] font-black text-cyan-300/90 uppercase tracking-wider">
                                <th class="px-6 py-4">Empresa</th>
                                <th class="px-6 py-4">Requerimiento</th>
                                <th class="px-6 py-4">Archivo</th>
                                <th class="px-6 py-4">Fecha Inicio</th>
                                <th class="px-6 py-4">Estado Actual</th>
                                <th class="px-6 py-4">Observación / Actualizar</th>
                                <th class="px-6 py-4 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/80 text-xs sm:text-sm text-slate-300">
                            @forelse ($listaAsignaciones as $desarrollo)
                                @php
                                    $req = $desarrollo->requerimiento;
                                    $empresaNombre = $req->empresaDependencia
                                        ?? ($req->EmpresaDependencia
                                        ?? 'Empresa sin registrar');
                                    $tituloReq = $req->Nombre
                                        ?? ($req->Descripcion
                                        ?? ('Requerimiento #' . $desarrollo->IdRequerimiento));
                                    $adjunto = $req->ArchivoAdjunto ?? null;

                                    $estado = $desarrollo->Estado ?? 'Pendiente';
                                    $badgeClasses = match ($estado) {
                                        'En Proceso', 'En Progreso' => 'bg-cyan-500/15 text-cyan-300 border-cyan-500/40',
                                        'En Pruebas' => 'bg-teal-500/15 text-teal-300 border-teal-500/40',
                                        'Finalizado', 'Completado', 'Resuelto' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40',
                                        'Rechazado' => 'bg-rose-500/15 text-rose-300 border-rose-500/40',
                                        default => 'bg-slate-800/90 text-slate-300 border-slate-700',
                                    };

                                    $rowBg = $loop->even ? 'bg-slate-900/35' : 'bg-slate-950/30';
                                @endphp
                                <tr class="{{ $rowBg }} hover:bg-slate-800/65 transition duration-150 group">

                                    <!-- Empresa -->
                                    <td class="px-6 py-4 font-bold text-cyan-300 whitespace-nowrap border-l-2 border-transparent group-hover:border-cyan-400 transition-colors">
                                        {{ $empresaNombre }}
                                    </td>

                                    <!-- Nombre o descripción del requerimiento -->
                                    <td class="px-6 py-4 font-semibold text-white max-w-xs">
                                        <p class="line-clamp-2" title="{{ $tituloReq }}">{{ $tituloReq }}</p>
                                    </td>

                                    <!-- Archivo -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($adjunto)
                                            <a href="{{ Route::has('adjuntos.download') ? route('adjuntos.download', ['filename' => $adjunto]) : asset('storage/' . $adjunto) }}"
                                               target="_blank"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-cyan-500/10 hover:bg-cyan-500 text-cyan-300 hover:text-slate-950 border border-cyan-500/30 font-bold text-xs transition duration-150 no-underline">
                                                <span>Ver Adjunto</span>
                                            </a>
                                        @else
                                            <span class="text-slate-500 text-xs italic">Sin archivo</span>
                                        @endif
                                    </td>

                                    <!-- Fecha Inicio -->
                                    <td class="px-6 py-4 font-mono text-xs text-slate-400 whitespace-nowrap">
                                        {{ $desarrollo->FechaInicio ?? 'Pendiente' }}
                                    </td>

                                    <!-- Estado Actual -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $badgeClasses }}">
                                            {{ $estado }}
                                        </span>
                                    </td>

                                    <!-- Formulario Unificado para Actualizar Estado y Observación -->
                                    <td class="px-6 py-4" colspan="2">
                                        <form method="POST"
                                              action="{{ route('desarrollorequerimiento.update', $desarrollo->IdDesarrolloRequerimiento) }}"
                                              class="m-0 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                                            @csrf
                                            @method('PUT')

                                            <div class="flex flex-col sm:flex-row gap-2 w-full">
                                                <select name="Estado"
                                                        class="bg-slate-950/90 border border-slate-700/90 hover:border-cyan-500/50 rounded-xl px-2.5 py-1.5 text-xs text-slate-200 shadow-inner focus:outline-none focus:border-cyan-500 cursor-pointer transition">
                                                    <option value="Pendiente" {{ $desarrollo->Estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                                    <option value="En Progreso" {{ $desarrollo->Estado == 'En Progreso' ? 'selected' : '' }}>En Progreso</option>
                                                    <option value="Finalizado" {{ $desarrollo->Estado == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                                                </select>

                                                <input type="text"
                                                       name="Observacion"
                                                       value="{{ $desarrollo->Observacion }}"
                                                       placeholder="Agregar observación..."
                                                       class="w-full bg-slate-950/90 border border-slate-700/90 hover:border-cyan-500/50 rounded-xl px-3 py-1.5 text-xs text-slate-200 placeholder-slate-500 shadow-inner focus:outline-none focus:border-cyan-500 transition">
                                            </div>

                                            <button type="submit"
                                                    class="bg-gradient-to-r from-cyan-500 to-emerald-500 hover:from-cyan-400 hover:to-emerald-400 text-slate-950 font-extrabold px-4 py-2 rounded-xl text-xs uppercase tracking-wider shadow-md shadow-cyan-500/20 hover:shadow-cyan-400/30 transition duration-200 whitespace-nowrap cursor-pointer">
                                                Actualizar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-medium">
                                        No tienes requerimientos asignados actualmente.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <!-- Pie de página -->
        <footer
            class="relative z-10 text-center py-5 text-xs font-medium text-slate-500 border-t border-slate-800/80 bg-slate-950/80 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Todos los derechos reservados.
        </footer>

    </div>
</x-guest-layout>