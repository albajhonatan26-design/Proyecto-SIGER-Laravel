<x-guest-layout>
    <div class="relative min-h-screen w-full flex flex-col justify-between bg-slate-950 text-slate-100 font-sans antialiased overflow-x-hidden">

        <!-- Efectos de Fondo Luminosos -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Navbar Superior -->
        <nav aria-label="Navegación principal"
             class="relative z-10 flex items-center justify-between border-b border-slate-800/90 bg-slate-900/95 px-6 py-4 backdrop-blur-xl shadow-xl shadow-black/40 md:px-16">
            <a href="{{ url('/index.php') }}"
               class="group flex items-center gap-3 text-xl font-black tracking-wider text-white transition hover:opacity-95 no-underline">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 via-teal-400 to-emerald-500 text-sm font-black text-slate-950 shadow-md shadow-cyan-500/20 transition-transform duration-200 group-hover:scale-105">
                    S
                </div>
                <span>SIGER</span>
            </a>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/index.php/dashboard') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-cyan-500/40 bg-slate-800 px-5 py-2.5 text-xs font-bold tracking-wider text-cyan-300 no-underline transition hover:bg-slate-700 hover:text-white">
                        IR AL PANEL
                    </a>
                @else
                    <a href="{{ url('/index.php/login') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-cyan-500 to-emerald-500 px-5 py-2.5 text-xs font-extrabold tracking-wider text-slate-950 shadow-md shadow-cyan-500/20 no-underline transition hover:from-cyan-400 hover:to-emerald-400">
                        INICIAR SESIÓN
                    </a>
                @endauth
            </div>
        </nav>

        <!-- Sección Principal -->
        <main class="relative z-10 mx-auto grid max-w-7xl flex-1 items-center gap-12 px-6 py-12 md:px-12 lg:grid-cols-12 lg:gap-8 lg:py-20">

            <!-- Columna Texto -->
            <div class="lg:col-span-7">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-emerald-400 shadow-sm shadow-emerald-500/10">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Plataforma Empresarial
                </div>

                <h1 class="mb-6 text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Sistema de Gestión de <span class="bg-gradient-to-r from-cyan-400 to-emerald-400 bg-clip-text text-transparent">Requerimientos</span>
                </h1>

                <p class="mb-8 max-w-2xl text-base text-slate-400 sm:text-lg leading-relaxed">
                    Optimiza el registro, seguimiento y control de requerimientos de tu empresa.
                    Una plataforma integral centralizada para gestionar solicitudes de manera eficiente.
                </p>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <a href="{{ url('/index.php/login') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-cyan-500 to-emerald-500 px-8 py-3.5 text-sm font-extrabold tracking-wider text-slate-950 shadow-lg shadow-cyan-500/25 no-underline transition hover:from-cyan-400 hover:to-emerald-400 hover:shadow-cyan-400/35">
                        INICIAR SESIÓN
                    </a>
                </div>
            </div>

            <!-- Columna Tarjeta Visual -->
            <div class="flex justify-center lg:col-span-5">
                <div class="w-full max-w-md rounded-2xl border border-slate-800/90 bg-slate-900/70 p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">

                    <div class="mb-6 border-b border-slate-800/80 pb-4">
                        <h2 class="text-xs font-bold uppercase tracking-widest text-cyan-400">
                            Módulos del Sistema
                        </h2>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 rounded-xl border border-slate-800/80 bg-slate-950/60 p-4 transition hover:border-cyan-500/40 hover:bg-slate-900/90">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-cyan-500/30 bg-cyan-500/10 text-cyan-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-100">Gestión de Solicitudes</h3>
                                <p class="mt-0.5 text-xs text-slate-400">Crea y clasifica tus requerimientos en tiempo real.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-xl border border-slate-800/80 bg-slate-950/60 p-4 transition hover:border-cyan-500/40 hover:bg-slate-900/90">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-cyan-500/30 bg-cyan-500/10 text-cyan-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-100">Seguimiento Ágil</h3>
                                <p class="mt-0.5 text-xs text-slate-400">Monitorea el estado y asignaciones al instante.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-xl border border-slate-800/80 bg-slate-950/60 p-4 transition hover:border-emerald-500/40 hover:bg-slate-900/90">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-100">Acceso Seguro</h3>
                                <p class="mt-0.5 text-xs text-slate-400">Autenticación robusta y control de permisos.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </main>

        <!-- Pie de página -->
        <footer class="relative z-10 border-t border-slate-800/80 bg-slate-950/90 py-5 text-center text-xs font-medium text-slate-500 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Todos los derechos reservados.
        </footer>

    </div>
</x-guest-layout>