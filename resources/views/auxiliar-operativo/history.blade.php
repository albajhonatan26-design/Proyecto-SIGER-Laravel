<x-app-layout>
    <div
        class="min-h-screen w-full flex flex-col justify-between bg-slate-950 text-slate-100 font-sans relative overflow-x-hidden">

        <!-- Efectos de Fondo Luminosos -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <main class="relative z-10 max-w-7xl mx-auto px-6 py-10 w-full flex-grow">

            <!-- Encabezado -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold text-cyan-300 bg-cyan-950/80 border border-cyan-700/70 mb-3">
                        <span class="w-2 h-2 rounded-full bg-cyan-400"></span> Auxiliar Operativo
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                        Historial de Requerimientos
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">
                        Requerimientos registrados por Auxiliar Operativo en SIGER.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}"
                        class="px-4 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:text-white hover:bg-slate-800 text-xs font-bold uppercase tracking-wider transition no-underline">
                        Dashboard
                    </a>
                    <a href="{{ route('requirements.create') }}"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-500 to-emerald-500 hover:from-cyan-400 hover:to-emerald-400 text-slate-950 text-xs font-extrabold uppercase tracking-wider px-5 py-2.5 rounded-xl shadow-lg shadow-cyan-500/20 transition no-underline">
                        <span>+ Nuevo Requerimiento</span>
                    </a>
                </div>
            </div>

            <!-- Tabla de Requerimientos -->
            <div
                class="bg-slate-900/80 backdrop-blur-2xl border border-slate-800 rounded-2xl shadow-2xl shadow-black/50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-800 bg-slate-900 text-[11px] font-black uppercase tracking-wider text-slate-400">
                                <th class="py-4 px-5">ID</th>
                                <th class="py-4 px-5">Empresa / Dependencia</th>
                                <th class="py-4 px-5">Medio</th>
                                <th class="py-4 px-5">Prioridad</th>
                                <th class="py-4 px-5">Descripción</th>
                                <th class="py-4 px-5">Fecha</th>
                                <th class="py-4 px-5">Adjunto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/80 text-xs sm:text-sm">
                            @forelse ($requirements as $req)
                                @php
                                    $idReq = $req->IdRequerimiento ?? $req->id ?? '-';
                                    $empresa = $req->empresaDependencia ?? ($req->EmpresaDependencia ?? '-');
                                    $medio = $req->medioRecepcion ?? ($req->MedioRecepcion ?? '-');
                                    $prioridad = $req->Prioridad ?? 'Media';
                                    $descripcion = $req->Descripcion ?? '';
                                    $fecha = $req->FechaCreacion ?? (optional($req->created_at)->format('Y-m-d') ?? '-');
                                    $adjunto = $req->ArchivoAdjunto ?? null;
                                @endphp
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="py-4 px-5 font-bold text-cyan-300 whitespace-nowrap">
                                        #{{ $idReq }}
                                    </td>
                                    <td class="py-4 px-5 font-semibold text-white">
                                        {{ $empresa }}
                                    </td>
                                    <td class="py-4 px-5 text-slate-300 whitespace-nowrap">
                                        {{ $medio }}
                                    </td>
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        @if ($prioridad === 'Alta')
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-500/15 text-rose-300 border border-rose-500/30">
                                                Alta
                                            </span>
                                        @elseif ($prioridad === 'Baja')
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                                Baja
                                            </span>
                                        @else
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                                                Media
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-slate-300 max-w-md">
                                        <p class="line-clamp-2">{{ $descripcion }}</p>
                                    </td>
                                    <td class="py-4 px-5 text-slate-400 whitespace-nowrap">
                                        {{ $fecha }}
                                    </td>
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        @if ($adjunto)
                                            <a href="{{ route('adjuntos.download', ['filename' => $adjunto]) }}"
                                                class="text-cyan-400 hover:text-cyan-300 underline font-semibold text-xs">
                                                Descargar
                                            </a>
                                        @else
                                            <span class="text-slate-500 text-xs">Sin archivo</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 px-5 text-center text-sm text-slate-400">
                                        Aún no tienes requerimientos registrados en tu historial.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>

        <footer
            class="relative z-10 text-center py-5 text-xs font-medium text-slate-500 border-t border-slate-800/80 bg-slate-950/80 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Todos los derechos reservados.
        </footer>
    </div>
</x-app-layout>