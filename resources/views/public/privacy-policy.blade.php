@extends('layouts.app')

@section('title', 'Política de Privacidad y Protección de Datos — ' . config('branding.client_name', 'Clínica Sur Hospital'))
@section('meta_description', 'Política de Privacidad, Cookies, Derechos de Protección de Datos (LOPDP) y Términos y Condiciones de Clínica Sur Hospital.')

@section('content')
<div class="bg-[#F7F8FC] min-h-screen">
    <!-- Hero Banner -->
    <section class="bg-gradient-to-br from-brand-primary via-[#023873] to-slate-900 text-white py-14 sm:py-16 relative overflow-hidden">
        <div class="absolute -right-24 -top-24 w-72 h-72 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-24 -bottom-24 w-72 h-72 bg-brand-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-bold uppercase tracking-wider text-blue-100 mb-4">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span>Cumplimiento LOPDP &bull; República del Ecuador</span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">
                Política de Privacidad y Protección de Datos
            </h1>
            <p class="mt-3 text-sm sm:text-base text-blue-100/90 max-w-3xl leading-relaxed">
                En <strong>{{ config('branding.client_name', 'Clínica Sur Hospital') }}</strong> ({{ config('branding.banking.account_holder', 'GALPE S.A.') }}) resguardamos tus datos personales y tu información clínica bajo estrictos estándares de confidencialidad, secreto médico y cumplimiento de la Ley Orgánica de Protección de Datos Personales (LOPDP) del Ecuador.
            </p>

            <!-- Quick Anchor Navigation -->
            <div class="mt-8 flex flex-wrap gap-2.5">
                <a href="#privacidad" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white text-brand-primary font-bold text-xs shadow-sm hover:bg-blue-50 transition-colors">
                    <span>1. Política de Privacidad</span>
                </a>
                <a href="#cookies" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 font-semibold text-xs transition-colors">
                    <span>2. Cookies</span>
                </a>
                <a href="#derechos-proteccion-datos" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 font-semibold text-xs transition-colors">
                    <span>3. Derechos de Protección de Datos</span>
                </a>
                <a href="#terminos-condiciones" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 font-semibold text-xs transition-colors">
                    <span>4. Términos y Condiciones</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Main Legal Content -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
        <!-- Institutional Identification Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-brand-primary">Responsable del Tratamiento</span>
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 mt-0.5">
                        {{ config('branding.client_name', 'Clínica Sur Hospital') }} — {{ config('branding.banking.account_holder', 'GALPE S.A.') }}
                    </h2>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold shrink-0">
                    Actualizado: {{ date('Y') }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-5 text-xs text-slate-600">
                <div>
                    <span class="block text-[11px] font-bold uppercase text-slate-400">RUC</span>
                    <span class="font-bold text-slate-800">{{ config('branding.banking.identification', '0992674237001') }}</span>
                </div>
                <div>
                    <span class="block text-[11px] font-bold uppercase text-slate-400">Dirección</span>
                    <span class="font-semibold text-slate-800">{{ config('branding.contact.address', 'José Mascote 2123, Guayaquil, Ecuador') }}</span>
                </div>
                <div>
                    <span class="block text-[11px] font-bold uppercase text-slate-400">Correo Electrónico</span>
                    <a href="mailto:{{ config('branding.contact.email', 'info@surhospital.net') }}" class="font-bold text-brand-primary hover:underline">
                        {{ config('branding.contact.email', 'info@surhospital.net') }}
                    </a>
                </div>
                <div>
                    <span class="block text-[11px] font-bold uppercase text-slate-400">Teléfono PBX</span>
                    <span class="font-bold text-slate-800">{{ config('branding.contact.phone_display', '042 590670 Ext. 100 / Ext. 0') }}</span>
                </div>
            </div>
        </div>

        <!-- 1. POLÍTICA DE PRIVACIDAD -->
        <article id="privacidad" class="scroll-mt-28 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-brand-soft text-brand-primary flex items-center justify-center font-black text-lg shrink-0">
                    1
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900">Política de Privacidad</h2>
                    <p class="text-xs text-slate-500">Tratamiento de datos personales y datos sensibles de salud (LOPDP)</p>
                </div>
            </div>

            <div class="space-y-4 text-sm text-slate-600 leading-relaxed">
                <div class="p-4 rounded-2xl bg-brand-soft/60 border border-brand-primary/15 text-slate-800 text-xs sm:text-sm">
                    <strong>Compromiso de Confidencialidad y Secreto Médico:</strong> Todos los datos personales y clínicos ingresados en nuestra plataforma web, portal del paciente y módulos de atención médica son tratados bajo el principio de confidencialidad, seguridad de la información y secreto profesional médico vigente en la República del Ecuador.
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1.5">1.1. Datos Personales que Recopilamos</h3>
                    <p>Para la prestación de nuestros servicios médicos y hospitalarios podemos recopilar y procesar:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1.5 pl-2">
                        <li><strong>Datos de identificación y contacto:</strong> nombres completos, número de cédula de ciudadanía o pasaporte, fecha de nacimiento, género, correo electrónico, número telefónico y domicilio.</li>
                        <li><strong>Datos sensibles relativos a la salud:</strong> motivo de consulta, antecedentes médicos, alergias, diagnósticos, prescripciones, resultados clínicos e Historia Clínica Electrónica (EHR).</li>
                        <li><strong>Datos administrativos y de pago:</strong> especialidad médica solicitada, médico tratante, comprobantes de transferencia bancaria, referencias de enlace de pago y facturación.</li>
                        <li><strong>Datos técnicos de trazabilidad:</strong> fecha, hora, dirección IP y agente de navegador al momento de otorgar el consentimiento electrónico, con fines de auditoría y respaldo legal.</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1.5">1.2. Finalidad del Tratamiento</h3>
                    <p>Tus datos personales y de salud serán utilizados exclusivamente para:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1.5 pl-2">
                        <li>Gestionar el agendamiento, reprogramación, confirmación y control de tus citas médicas en línea y presenciales.</li>
                        <li>Crear, actualizar y resguardar tu Historia Clínica Electrónica y brindar continuidad asistencial con nuestros especialistas.</li>
                        <li>Enviar notificaciones operativas, recordatorios de citas, enlaces de pago y comprobantes de recaudación por correo electrónico o WhatsApp institucional.</li>
                        <li>Validar pagos por transferencia bancaria o pasarelas autorizadas y emitir los comprobantes tributarios correspondientes.</li>
                        <li>Cumplir con obligaciones legales y regulatorias ante la Autoridad Sanitaria Nacional y demás entidades competentes.</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1.5">1.3. Base Legitimadora y Conservación</h3>
                    <p>
                        El tratamiento se sustenta en el <strong>consentimiento libre, específico, informado e inequívoco</strong> del titular (o su representante legal), así como en la ejecución de la prestación asistencial de salud y el cumplimiento de obligaciones legales contempladas en la Ley Orgánica de Protección de Datos Personales (LOPDP) y la Ley Orgánica de Salud del Ecuador. Los expedientes clínicos se conservarán durante los plazos mínimos obligatorios exigidos por la normativa sanitaria ecuatoriana.
                    </p>
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1.5">1.4. Medidas de Seguridad y Transferencia de Datos</h3>
                    <p>
                        Implementamos cifrado en tránsito (TLS/HTTPS), control de acceso basado en roles (administración, recepción, médicos tratantes y paciente) y registros de auditoría clínica. Clínica Sur Hospital <strong>no vende, cede ni comercializa</strong> tus datos personales con terceros. Únicamente podrán acceder a la información los profesionales de la salud involucrados en tu atención, proveedores tecnológicos indispensables bajo acuerdos de confidencialidad, o autoridades competentes mediante requerimiento legal motivado.
                    </p>
                </div>
            </div>
        </article>

        <!-- 2. POLÍTICA DE COOKIES -->
        <article id="cookies" class="scroll-mt-28 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/60 flex items-center justify-center font-black text-lg shrink-0">
                    2
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900">Política de Cookies</h2>
                    <p class="text-xs text-slate-500">Uso de cookies técnicas, de sesión y seguridad en la plataforma</p>
                </div>
            </div>

            <div class="space-y-4 text-sm text-slate-600 leading-relaxed">
                <p>
                    Nuestro sitio web y portal de agendamiento utilizan cookies estrictamente necesarias y tecnologías de almacenamiento local para garantizar el correcto funcionamiento técnico, la seguridad de tu sesión y una navegación fluida.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-1.5">
                        <h3 class="text-sm font-extrabold text-slate-900">Cookies Técnicas y de Sesión (Esenciales)</h3>
                        <p class="text-xs text-slate-600">
                            Permiten mantener tu sesión iniciada de forma segura en el Portal del Paciente, conservar el progreso de tu reserva en el asistente de citas y habilitar la navegación entre pantallas.
                        </p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-1.5">
                        <h3 class="text-sm font-extrabold text-slate-900">Cookies de Seguridad (Protección CSRF)</h3>
                        <p class="text-xs text-slate-600">
                            Protegen los formularios de registro, inicio de sesión, consulta de cédula y confirmación de pagos contra accesos no autorizados o suplantación de peticiones.
                        </p>
                    </div>
                </div>

                <p>
                    Puedes configurar o deshabilitar las cookies desde la sección de privacidad de tu navegador web (Chrome, Edge, Firefox, Safari). Ten en cuenta que bloquear las cookies técnicas esenciales puede impedir el inicio de sesión o la finalización del proceso de agendamiento en línea.
                </p>
            </div>
        </article>

        <!-- 3. DERECHOS DE PROTECCIÓN DE DATOS -->
        <article id="derechos-proteccion-datos" class="scroll-mt-28 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/60 flex items-center justify-center font-black text-lg shrink-0">
                    3
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900">Derechos de Protección de Datos</h2>
                    <p class="text-xs text-slate-500">Derechos del Titular conforme a la Ley Orgánica de Protección de Datos Personales (LOPDP)</p>
                </div>
            </div>

            <div class="space-y-4 text-sm text-slate-600 leading-relaxed">
                <p>
                    Como titular de tus datos personales, la LOPDP del Ecuador te reconoce el derecho a ejercer en cualquier momento los siguientes derechos sobre la información tratada por Clínica Sur Hospital:
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70">
                        <span class="font-extrabold text-slate-900 block mb-1">Derecho de Acceso e Información</span>
                        <span>Conocer qué datos personales y registros clínicos tuyos se encuentran almacenados, su origen, finalidad y cómo están siendo tratados.</span>
                    </div>
                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70">
                        <span class="font-extrabold text-slate-900 block mb-1">Derecho de Rectificación y Actualización</span>
                        <span>Solicitar la corrección de datos inexactos, incompletos o desactualizados (teléfono, correo, dirección o datos de contacto).</span>
                    </div>
                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70">
                        <span class="font-extrabold text-slate-900 block mb-1">Derecho de Eliminación / Cancelación</span>
                        <span>Solicitar la supresión de tus datos cuando ya no sean necesarios para la finalidad que motivó su recopilación, salvo obligación legal sanitaria de conservación.</span>
                    </div>
                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70">
                        <span class="font-extrabold text-slate-900 block mb-1">Derecho de Oposición y Revocatoria</span>
                        <span>Oponerte a determinados tratamientos o revocar el consentimiento otorgado en cualquier momento, sin que ello afecte la licitud de los tratamientos previos.</span>
                    </div>
                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70">
                        <span class="font-extrabold text-slate-900 block mb-1">Derecho a la Portabilidad</span>
                        <span>Recibir tus datos personales en un formato estructurado, compatible y de lectura mecánica para trasladarlos a otro responsable cuando proceda.</span>
                    </div>
                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70">
                        <span class="font-extrabold text-slate-900 block mb-1">Derecho a la Suspensión del Tratamiento</span>
                        <span>Solicitar la limitación temporal del tratamiento de tus datos mientras se verifica su exactitud o se atiende una impugnación.</span>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-900 text-slate-200 text-xs sm:text-sm space-y-2">
                    <p class="font-bold text-white">¿Cómo ejercer tus Derechos de Protección de Datos?</p>
                    <p class="text-slate-300">
                        Puedes presentar tu solicitud formal adjuntando copia de tu documento de identidad a través de nuestro correo oficial
                        <a href="mailto:{{ config('branding.contact.email', 'info@surhospital.net') }}" class="text-blue-300 font-bold underline">{{ config('branding.contact.email', 'info@surhospital.net') }}</a>
                        o de forma presencial en nuestras instalaciones ubicadas en <strong>{{ config('branding.contact.address', 'José Mascote 2123, Guayaquil, Ecuador') }}</strong>. Tu requerimiento será atendido dentro del plazo máximo de 15 días establecido por la LOPDP.
                    </p>
                </div>
            </div>
        </article>

        <!-- 4. TÉRMINOS Y CONDICIONES -->
        <article id="terminos-condiciones" class="scroll-mt-28 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-700 border border-indigo-200/60 flex items-center justify-center font-black text-lg shrink-0">
                    4
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900">Términos y Condiciones</h2>
                    <p class="text-xs text-slate-500">Condiciones generales de uso del portal y agendamiento de citas en línea</p>
                </div>
            </div>

            <div class="space-y-4 text-sm text-slate-600 leading-relaxed">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1">4.1. Objeto y Uso del Portal</h3>
                    <p>
                        El presente portal permite a los pacientes consultar especialidades médicas, disponibilidad de profesionales, agendar citas ambulatorias, gestionar reprogramaciones y acceder a la información de sus citas en <strong>{{ config('branding.client_name', 'Clínica Sur Hospital') }}</strong>. El usuario se compromete a proporcionar información veraz, exacta y actualizada al momento de registrarse o reservar un turno.
                    </p>
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1">4.2. Agendamiento, Confirmación y Pagos</h3>
                    <ul class="list-disc list-inside space-y-1.5 pl-2">
                        <li>La disponibilidad de horarios está sujeta a la agenda vigente de cada especialista.</li>
                        <li>Los pagos por <strong>Transferencia Bancaria</strong> a las cuentas oficiales de {{ config('branding.banking.account_holder', 'GALPE S.A.') }} y solicitudes mediante <strong>Enlace de Pago DataLink</strong> quedan sujetos a validación por nuestro equipo de recepción/admisiones para su confirmación definitiva.</li>
                        <li>El paciente debe presentarse con al menos 15 minutos de anticipación portando su documento de identidad original.</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1">4.3. Reprogramación, Cancelación y Emergencias</h3>
                    <p>
                        Las citas agendadas pueden ser reprogramadas o canceladas desde el Portal del Paciente o comunicándose con recepción a través de los canales oficiales ({{ config('branding.contact.phone', '042590670') }} / WhatsApp {{ config('branding.contact.whatsapp', '+593 99 778 3576') }}). Este sistema está destinado exclusivamente a consulta externa y procedimientos programados; <strong>ante una urgencia o emergencia médica, acude inmediatamente al área de Emergencias 24/7</strong> de la clínica.
                    </p>
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-1">4.4. Propiedad Intelectual y Modificaciones</h3>
                    <p>
                        Todos los contenidos, marcas, logotipos, diseños e interfaces de este portal pertenecen a {{ config('branding.client_name', 'Clínica Sur Hospital') }} o cuentan con autorización de uso. La clínica se reserva el derecho de actualizar estas políticas y términos para reflejar mejoras en el servicio o cambios normativos.
                    </p>
                </div>
            </div>
        </article>

        <!-- Bottom Action Bar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition-colors shadow-2xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Volver al Inicio</span>
            </a>
            <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-primary-dark text-white font-bold text-xs sm:text-sm transition-all shadow-md shadow-brand-primary/25">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Agendar Cita Médica</span>
            </a>
        </div>
    </section>
</div>
@endsection
