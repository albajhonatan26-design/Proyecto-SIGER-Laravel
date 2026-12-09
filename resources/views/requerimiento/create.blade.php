<x-app-layout>
    <div
        class="min-h-screen w-full flex flex-col justify-between bg-slate-950 text-slate-100 font-sans relative overflow-x-hidden">

        <!-- Efectos de Fondo Luminosos -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <!-- Navbar Superior -->
        <nav aria-label="Navegación principal"
            class="relative z-10 w-full bg-slate-900/95 backdrop-blur-md border-b border-slate-800 shadow-xl shadow-black/40 text-slate-100">
        </nav>

        <!-- Contenido Principal -->
        <main class="relative z-10 max-w-7xl mx-auto px-6 py-10 w-full flex-grow">

            <!-- Encabezado -->
            <div class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <div>
                    <span
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold text-cyan-300 bg-cyan-950/80 border border-cyan-700/70 mb-3">
                        <span class="w-2 h-2 rounded-full bg-cyan-400"></span> Registro de Solicitudes
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                        Crear Nuevo Requerimiento
                    </h1>
                </div>

                <!-- Botón para Abrir / Cerrar Bandeja de Gmail -->
                <button type="button" id="toggle-inbox-btn" aria-expanded="true"
                    class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-slate-900/95 hover:bg-slate-800 border border-slate-700/80 hover:border-cyan-500/50 text-xs font-bold text-slate-200 transition cursor-pointer shadow-lg shadow-black/30">
                    <span
                        class="w-2 h-2 rounded-full {{ auth()->user()->gmail_refresh_token ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }}"></span>
                    <span id="toggle-inbox-label">Ocultar bandeja de correo</span>
                    <svg id="toggle-inbox-chevron" class="w-4 h-4 text-cyan-400 transition-transform duration-200"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>

            <!-- Mensaje Temporal de Guardado / Vinculación Exitosa -->
            @if (session('success'))
                <div id="saved-banner" role="status" aria-live="polite"
                    class="flex items-center gap-3 bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 px-5 py-4 rounded-2xl mb-6 font-semibold text-sm shadow-lg shadow-emerald-950/50 transition-all duration-300">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Mensaje de Error de Sesión (ej. error al vincular Gmail) -->
            @if (session('error'))
                <div role="alert"
                    class="flex items-center gap-3 bg-rose-500/15 border border-rose-500/40 text-rose-300 px-5 py-4 rounded-2xl mb-6 font-semibold text-sm shadow-lg shadow-rose-950/40">
                    <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/30 text-red-300 px-5 py-4 rounded-xl mb-6 text-sm">
                    <p class="font-bold mb-2">Por favor corrige los siguientes campos:</p>
                    <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Grid Principal: Formulario (Izquierda) + Correos Entrantes (Derecha) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Formulario -->
                <div id="form-column"
                    class="lg:col-span-8 p-6 sm:p-10 bg-slate-900/75 backdrop-blur-2xl border border-slate-800 rounded-2xl shadow-2xl shadow-black/50 relative overflow-hidden transition-all duration-200">
                    <div
                        class="absolute top-0 left-1/4 w-1/2 h-1 bg-gradient-to-r from-transparent via-cyan-500/50 to-transparent">
                    </div>

                    <form id="requirement-form" method="POST" action="{{ route('requirements.store') }}"
                        enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- EmpresaDependencia -->
                            <div>
                                <label for="EmpresaDependencia"
                                    class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                    Empresa / Dependencia <span class="text-red-400">*</span>
                                </label>
                                <input type="text" id="EmpresaDependencia" name="EmpresaDependencia"
                                    value="{{ old('EmpresaDependencia') }}" required maxlength="150"
                                    placeholder="Ej. Alcaldía / Área Administrativa"
                                    class="w-full bg-slate-950/90 border border-slate-700/80 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition">
                                @error('EmpresaDependencia')
                                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- MedioRecepcion -->
                            <div>
                                <label for="MedioRecepcion"
                                    class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                    Medio de Recepción <span class="text-red-400">*</span>
                                </label>
                                <select id="MedioRecepcion" name="MedioRecepcion" required
                                    class="w-full bg-slate-950/90 border border-slate-700/80 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                                    <option value="" disabled {{ old('MedioRecepcion') ? '' : 'selected' }}>
                                        Selecciona un canal...</option>
                                    <option value="Correo" {{ old('MedioRecepcion') == 'Correo' ? 'selected' : '' }}>
                                        Correo</option>
                                    <option value="WhatsApp"
                                        {{ old('MedioRecepcion') == 'WhatsApp' ? 'selected' : '' }}>WhatsApp</option>
                                    <option value="Telefono"
                                        {{ old('MedioRecepcion') == 'Telefono' ? 'selected' : '' }}>Teléfono</option>
                                </select>
                                @error('MedioRecepcion')
                                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Campo dinámico para CorreoBandeja (cuando MedioRecepcion === 'Correo') -->
                        <div id="correo-bandeja-wrapper"
                            class="{{ old('MedioRecepcion') == 'Correo' ? '' : 'hidden' }}">
                            <label for="CorreoBandeja"
                                class="block text-xs font-bold uppercase tracking-wider text-cyan-300 mb-2">
                                Correo del Cliente (Bandeja)
                            </label>
                            <input type="email" id="CorreoBandeja" name="CorreoBandeja"
                                value="{{ old('CorreoBandeja', session('latest_inbox_email') ?? session('inbox_email')) }}"
                                maxlength="150" placeholder="cliente@correo.com"
                                class="w-full bg-slate-950/90 border border-cyan-500/60 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition">
                            @error('CorreoBandeja')
                                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Campo dinámico para ContactoOrigen (cuando MedioRecepcion es WhatsApp o Telefono) -->
                        <div id="contacto-origen-wrapper"
                            class="{{ in_array(old('MedioRecepcion'), ['WhatsApp', 'Telefono']) ? '' : 'hidden' }}">
                            <label for="ContactoOrigen"
                                class="block text-xs font-bold uppercase tracking-wider text-emerald-300 mb-2">
                                Teléfono / Contacto de Origen
                            </label>
                            <input type="text" id="ContactoOrigen" name="ContactoOrigen"
                                value="{{ old('ContactoOrigen') }}" maxlength="50" placeholder="Ej. 3001234567"
                                class="w-full bg-slate-950/90 border border-emerald-500/50 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/20 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition">
                            @error('ContactoOrigen')
                                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Prioridad -->
                        <div>
                            <label for="Prioridad"
                                class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                Prioridad <span class="text-red-400">*</span>
                            </label>
                            <select id="Prioridad" name="Prioridad" required
                                class="w-full bg-slate-950/90 border border-slate-700/80 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                                <option value="Baja" {{ old('Prioridad') == 'Baja' ? 'selected' : '' }}>Baja
                                </option>
                                <option value="Media" {{ old('Prioridad', 'Media') == 'Media' ? 'selected' : '' }}>
                                    Media</option>
                                <option value="Alta" {{ old('Prioridad') == 'Alta' ? 'selected' : '' }}>Alta
                                </option>
                            </select>
                            @error('Prioridad')
                                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Descripcion -->
                        <div>
                            <label for="Descripcion"
                                class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                Descripción <span class="text-red-400">*</span>
                            </label>
                            <textarea id="Descripcion" name="Descripcion" rows="4" required placeholder="Describe el requerimiento..."
                                class="w-full bg-slate-950/90 border border-slate-700/80 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition">{{ old('Descripcion') }}</textarea>
                            @error('Descripcion')
                                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- ArchivoAdjunto -->
                        <div>
                            <label for="ArchivoAdjunto"
                                class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                Archivo Adjunto (pdf, doc, docx, xlsx, png, jpg · máx 2MB)
                            </label>
                            <input type="file" id="ArchivoAdjunto" name="ArchivoAdjunto"
                                class="block w-full text-xs sm:text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border file:border-cyan-500/30 file:text-xs file:font-bold file:bg-cyan-500/15 file:text-cyan-300 hover:file:bg-cyan-500/25 cursor-pointer bg-slate-950/90 border border-slate-700/80 rounded-xl p-2">
                            @error('ArchivoAdjunto')
                                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="pt-6 border-t border-slate-800/80 flex flex-wrap items-center justify-end gap-3">
                            <a href="{{ route('dashboard') }}"
                                class="px-5 py-3 rounded-xl border border-slate-700 text-slate-300 hover:text-white hover:bg-slate-800 text-xs font-bold uppercase tracking-wider transition no-underline">
                                Cancelar
                            </a>

                            <button type="submit"
                                class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-500 to-emerald-500 hover:from-cyan-400 hover:to-emerald-400 text-slate-950 text-xs sm:text-sm font-extrabold uppercase tracking-wider px-7 py-3 rounded-xl shadow-lg shadow-cyan-500/20 cursor-pointer transition">
                                <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Guardar Requerimiento</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Panel Derecho: Correos Entrantes (Colapsable + Conexión por Usuario) -->
                <aside id="inbox-aside" aria-label="Correos entrantes"
                    class="lg:col-span-4 bg-slate-900/80 backdrop-blur-2xl border border-slate-800 rounded-2xl shadow-2xl shadow-black/50 overflow-hidden sticky top-6">
                    <div class="p-5 border-b border-slate-800 bg-slate-900/95 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div
                                class="w-10 h-10 rounded-xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-400 shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-sm font-black uppercase tracking-wider text-white truncate">
                                    Correos Entrantes
                                </h2>
                                <p class="text-[11px] text-slate-400 truncate">
                                    Selecciona un correo para cargar datos
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if (!empty(auth()->user()->gmail_refresh_token))
                                <span
                                    class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-cyan-500/15 text-cyan-300 border border-cyan-500/30">
                                    {{ count($incomingEmails ?? []) }}
                                    {{ count($incomingEmails ?? []) === 1 ? 'nuevo' : 'nuevos' }}
                                </span>
                            @endif

                            <!-- Botón rápido para cerrar el panel -->
                            <button type="button" id="close-inbox-btn" title="Cerrar bandeja"
                                aria-label="Cerrar bandeja de correo"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    @if (empty(auth()->user()->gmail_refresh_token))
                        <!-- Estado: Usuario sin cuenta de Gmail vinculada -->
                        <div class="p-6 text-center space-y-4">
                            <div
                                class="w-12 h-12 mx-auto rounded-2xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white">Conecta tu cuenta de Gmail</p>
                                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                                    Vincula tu correo personal para visualizar tus mensajes e importarlos al formulario.
                                </p>
                            </div>
                            <a href="{{ route('gmail.auth') }}"
                                class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-emerald-500 hover:from-cyan-400 hover:to-emerald-400 text-slate-950 font-extrabold text-xs uppercase tracking-wider shadow-lg shadow-cyan-500/20 transition no-underline">
                                Conectar mi Gmail
                            </a>
                        </div>
                    @else
                        <!-- Barra de cuenta vinculada y botón Cambiar correo -->
                        <div
                            class="px-4 py-2.5 bg-slate-950/90 border-b border-slate-800/90 flex items-center justify-between gap-2 text-[11px]">
                            <span class="text-emerald-400 font-semibold truncate"
                                title="{{ auth()->user()->gmail_email }}">
                                {{ auth()->user()->gmail_email }}
                            </span>
                            <form action="{{ route('gmail.disconnect') }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit"
                                    class="text-slate-400 hover:text-rose-400 font-bold underline cursor-pointer transition">
                                    Cambiar correo
                                </button>
                            </form>
                        </div>

                        <!-- Lista de correos -->
                        <div id="incoming-emails-list"
                            class="divide-y divide-slate-800/80 max-h-[500px] overflow-y-auto">
                            @forelse ($incomingEmails ?? [] as $mail)
                                <button type="button" data-email="{{ $mail['email'] }}"
                                    data-empresa="{{ $mail['empresa'] }}" data-body="{{ $mail['body'] }}"
                                    class="incoming-email-item w-full text-left p-4 hover:bg-slate-800/70 transition cursor-pointer group">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span
                                            class="text-xs font-extrabold text-cyan-300 group-hover:text-cyan-200 truncate">
                                            {{ $mail['email'] }}
                                        </span>
                                    </div>
                                    <p class="text-xs font-bold text-white line-clamp-1 mb-1">
                                        {{ $mail['subject'] }}
                                    </p>
                                    <p class="text-[11px] text-slate-400 line-clamp-2 leading-relaxed">
                                        {{ $mail['body'] }}
                                    </p>
                                    <div
                                        class="mt-2.5 inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-400">
                                        <span>Usar correo</span>
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                            aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </div>
                                </button>
                            @empty
                                <div class="p-6 text-center text-xs text-slate-400">
                                    No se encontraron mensajes recientes en tu bandeja de entrada.
                                </div>
                            @endforelse
                        </div>
                    @endif

                    <div
                        class="p-4 bg-slate-950/70 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between">
                        <span>Canal automático</span>
                        <span class="text-cyan-400 font-semibold">Correo</span>
                    </div>
                </aside>

            </div>

        </main>

        <!-- Pie de página -->
        <footer
            class="relative z-10 text-center py-5 text-xs font-medium text-slate-500 border-t border-slate-800/80 bg-slate-950/80 backdrop-blur-md">
            © {{ date('Y') }} SIGER · Sistemas GYG — Todos los derechos reservados.
        </footer>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const savedBanner = document.getElementById('saved-banner');
            if (savedBanner) {
                setTimeout(function() {
                    savedBanner.classList.add('opacity-0', '-translate-y-1');
                    setTimeout(function() {
                        savedBanner.remove();
                    }, 500);
                }, 3500);
            }

            // Control para abrir/cerrar la bandeja de correo
            const toggleInboxBtn = document.getElementById('toggle-inbox-btn');
            const closeInboxBtn = document.getElementById('close-inbox-btn');
            const toggleInboxLabel = document.getElementById('toggle-inbox-label');
            const toggleInboxChevron = document.getElementById('toggle-inbox-chevron');
            const inboxAside = document.getElementById('inbox-aside');
            const formColumn = document.getElementById('form-column');

            function setInboxOpen(isOpen) {
                if (!inboxAside || !formColumn || !toggleInboxBtn) return;

                inboxAside.classList.toggle('hidden', !isOpen);
                formColumn.classList.toggle('lg:col-span-8', isOpen);
                formColumn.classList.toggle('lg:col-span-12', !isOpen);

                toggleInboxBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                if (toggleInboxLabel) {
                    toggleInboxLabel.textContent = isOpen ? 'Ocultar bandeja de correo' : 'Abrir bandeja de correo';
                }
                if (toggleInboxChevron) {
                    toggleInboxChevron.classList.toggle('rotate-180', !isOpen);
                }

                try {
                    localStorage.setItem('siger_inbox_open', isOpen ? '1' : '0');
                } catch (e) {}
            }

            // Recordar preferencia del usuario (abierta por defecto)
            let initialInboxOpen = true;
            try {
                const savedPref = localStorage.getItem('siger_inbox_open');
                if (savedPref === '0') initialInboxOpen = false;
            } catch (e) {}
            setInboxOpen(initialInboxOpen);

            if (toggleInboxBtn) {
                toggleInboxBtn.addEventListener('click', function() {
                    const currentlyOpen = !inboxAside.classList.contains('hidden');
                    setInboxOpen(!currentlyOpen);
                });
            }

            if (closeInboxBtn) {
                closeInboxBtn.addEventListener('click', function() {
                    setInboxOpen(false);
                });
            }

            const medioSelect = document.getElementById('MedioRecepcion');
            const correoWrapper = document.getElementById('correo-bandeja-wrapper');
            const correoInput = document.getElementById('CorreoBandeja');
            const contactoWrapper = document.getElementById('contacto-origen-wrapper');
            const contactoInput = document.getElementById('ContactoOrigen');
            const empresaInput = document.getElementById('EmpresaDependencia');
            const descripcionInput = document.getElementById('Descripcion');
            const emailItems = document.querySelectorAll('.incoming-email-item');
            const defaultSessionEmail = @json(session('latest_inbox_email') ?? (session('inbox_email') ?? ''));

            function syncChannelFields(focusCorreo = false) {
                const val = medioSelect.value;
                const isCorreo = val === 'Correo';
                const isContacto = val === 'WhatsApp' || val === 'Telefono';

                correoWrapper.classList.toggle('hidden', !isCorreo);
                contactoWrapper.classList.toggle('hidden', !isContacto);

                if (isCorreo) {
                    if (!correoInput.value.trim() && defaultSessionEmail) {
                        correoInput.value = defaultSessionEmail;
                    }
                    if (focusCorreo) {
                        correoInput.focus();
                    }
                } else if (isContacto && focusCorreo) {
                    contactoInput.focus();
                }
            }

            medioSelect.addEventListener('change', function() {
                syncChannelFields(true);
            });

            emailItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    const email = this.getAttribute('data-email') || '';
                    const empresa = this.getAttribute('data-empresa') || '';
                    const body = this.getAttribute('data-body') || '';

                    medioSelect.value = 'Correo';
                    syncChannelFields(false);

                    correoInput.value = email;

                    if (empresa && !empresaInput.value.trim()) {
                        empresaInput.value = empresa;
                    }
                    if (body && !descripcionInput.value.trim()) {
                        descripcionInput.value = body;
                    }

                    emailItems.forEach(el => el.classList.remove('bg-cyan-500/10', 'border-l-2',
                        'border-cyan-400'));
                    this.classList.add('bg-cyan-500/10', 'border-l-2', 'border-cyan-400');

                    correoInput.focus();
                });
            });

            syncChannelFields(false);
        });
    </script>
</x-app-layout>