<x-guest-layout>
    <div
        class="relative min-h-screen w-full flex flex-col justify-between bg-slate-950 text-slate-100 font-sans antialiased overflow-x-hidden">

        <!-- Efectos de Fondo Luminosos -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <!-- Formulario Recuperar Contraseña Centrado -->
        <main class="relative z-10 flex-grow flex items-center justify-center px-4 py-12">
            <div
                class="w-full max-w-md rounded-2xl border border-slate-800/90 bg-slate-900/80 p-8 shadow-[0_25px_70px_rgba(0,0,0,0.65)] ring-1 ring-white/5 backdrop-blur-2xl">

                <div class="text-center mb-6">
                    <a href="" 
                        class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 via-teal-400 to-emerald-500 text-lg font-black text-slate-950 shadow-lg shadow-cyan-500/20 no-underline transition-transform duration-200 hover:scale-105 hover:ring-2 hover:ring-cyan-400/50">
                        S
                    </a>
                    <h1 class="text-2xl font-black text-white tracking-tight">Recuperar Contraseña</h1>
                    <p class="mt-2 text-sm text-slate-400 leading-relaxed">
                        ¿Olvidaste tu contraseña? No hay problema. Indícanos tu correo electrónico y te enviaremos un
                        enlace para restablecerla y elegir una nueva.
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status
                    class="mb-5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-3.5 text-sm font-medium text-emerald-300"
                    :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" value="Correo electrónico"
                            class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5" />
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </span>
                            <x-text-input id="email"
                                class="block w-full pl-10 pr-4 py-3 bg-slate-950/90 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-sm transition duration-200"
                                type="email" name="email" :value="old('email')" placeholder="correo@empresa.com"
                                required autofocus />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-400" />
                    </div>

                    <div class="pt-1">
                        <x-primary-button
                            class="w-full justify-center py-3 px-4 bg-gradient-to-r from-cyan-500 to-emerald-500 hover:from-cyan-400 hover:to-emerald-400 text-slate-950 font-extrabold text-xs sm:text-sm uppercase tracking-wider rounded-xl transition duration-200 shadow-lg shadow-cyan-500/20 hover:shadow-cyan-400/35 active:scale-[0.99] cursor-pointer">
                            Enviar enlace de restablecimiento
                        </x-primary-button>
                    </div>
                </form>

                @if (Route::has('login'))
                    <div class="mt-6 text-center text-xs">
                        <a href="{{ route('login') }}"
                            class="text-slate-400 hover:text-cyan-400 no-underline transition-colors">
                            Volver a iniciar sesión
                        </a>
                    </div>
                @endif

            </div>
        </main>

        <!-- Footer -->
        <footer
            class="relative z-10 py-5 text-center text-xs font-medium text-slate-500 border-t border-slate-800/80 bg-slate-950/90 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Todos los derechos reservados.
        </footer>

    </div>
</x-guest-layout>
