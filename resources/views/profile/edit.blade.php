<x-app-layout>
    <div class="min-h-screen w-full flex flex-col justify-between bg-slate-950 text-slate-100 font-sans relative overflow-x-hidden">

        <!-- Efectos de Fondo Luminosos -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Navbar Superior (Navegación Principal + Perfil) -->
        <nav aria-label="Navegación principal"
             class="relative z-10 w-full bg-slate-900/95 backdrop-blur-md border-b border-slate-800 shadow-xl shadow-black/40 text-slate-100">
           
        </nav>

        <!-- Contenido Principal -->
        <main class="relative z-10 max-w-7xl mx-auto px-6 sm:px-10 py-10 w-full flex-grow flex flex-col">

            <!-- Encabezado de la Sección -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold text-cyan-300 bg-cyan-950/90 border border-cyan-700/80 mb-3 shadow-sm">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span> Configuración de la Cuenta
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                        Editar Perfil
                    </h1>
                </div>

                <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-slate-900/90 border border-slate-800 text-xs text-slate-300 shadow-sm self-start sm:self-auto">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                    <span class="font-semibold truncate max-w-[240px]">{{ Auth::user()->email }}</span>
                </div>
            </div>

            <!-- Secciones de Formulario -->
            <div class="space-y-8">

                <!-- Información del Perfil -->
                <section aria-label="Información del perfil"
                         class="p-6 sm:p-8 bg-slate-900/90 backdrop-blur-2xl border border-slate-800 rounded-2xl shadow-2xl shadow-black/60 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-cyan-500/60 via-emerald-400/40 to-transparent"></div>
                    <div class="max-w-2xl text-slate-100">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </section>

                <!-- Actualizar Contraseña -->
                <section aria-label="Actualizar contraseña"
                         class="p-6 sm:p-8 bg-slate-900/90 backdrop-blur-2xl border border-slate-800 rounded-2xl shadow-2xl shadow-black/60 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-cyan-500/60 via-transparent to-transparent"></div>
                    <div class="max-w-2xl text-slate-100">
                        @include('profile.partials.update-password-form')
                    </div>
                </section>

                <!-- Eliminar Cuenta -->
                <section aria-label="Eliminar cuenta"
                         class="p-6 sm:p-8 bg-slate-900/90 backdrop-blur-2xl border border-red-900/40 rounded-2xl shadow-2xl shadow-black/60 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-red-500/50 via-transparent to-transparent"></div>
                    <div class="max-w-2xl text-slate-100">
                        @include('profile.partials.delete-user-form')
                    </div>
                </section>

            </div>
        </main>

        <!-- Pie de página -->
        <footer class="relative z-10 text-center py-6 text-sm font-semibold text-slate-400 border-t border-slate-800 bg-slate-950/90 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Todos los derechos reservados.
        </footer>

    </div>
</x-app-layout>