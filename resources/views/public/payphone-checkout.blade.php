@extends('layouts.app')

@section('title', 'Pago en Línea Payphone — ' . config('branding.app_name', 'SurHospital Citas'))

@push('head')
    @if($isConfigured)
        <link rel="stylesheet" href="https://cdn.payphonetodoesposible.com/box/v2.0/payphone-payment-box.css">
        <script type="module" src="https://cdn.payphonetodoesposible.com/box/v2.0/payphone-payment-box.js"></script>
    @endif
@endpush

@section('content')
<div class="bg-[#F7F8FC] min-h-[82vh] py-8 sm:py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Header Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-orange-700 text-[11px] font-extrabold uppercase tracking-wider">
                    <span>💳</span>
                    <span>Cajita de Pagos Payphone</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900">Finaliza el pago de tu cita</h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Cita <strong class="font-mono text-slate-800">#{{ $appointment->code }}</strong> &bull;
                    {{ $appointment->specialty?->name ?? 'Consulta Médica' }} con {{ $appointment->doctor?->user?->name ?? 'Especialista' }}
                </p>
            </div>

            <div class="sm:text-right bg-brand-soft/60 border border-brand-primary/15 px-5 py-3.5 rounded-2xl shrink-0">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Total a Pagar</span>
                <span class="text-2xl sm:text-3xl font-black text-brand-primary">${{ number_format((float) $appointment->price, 2) }}</span>
                <span class="text-xs font-bold text-brand-primary/80 ml-0.5">USD</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left: Payphone Payment Box -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                @if($isConfigured && $boxConfig)
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Pagar con Tarjeta o App Payphone</h2>
                            <p class="text-xs text-slate-500">Visa, Mastercard, Diners, Discover o Saldo Payphone</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg">
                            🔒 Conexión Segura
                        </span>
                    </div>

                    <!-- Payphone Widget Container -->
                    <div id="pp-loading" class="py-8 text-center space-y-2 text-xs text-slate-500">
                        <div class="w-8 h-8 border-2 border-orange-500 border-t-transparent rounded-full animate-spin mx-auto"></div>
                        <p class="font-semibold">Cargando Cajita de Pagos Payphone...</p>
                    </div>

                    <div id="pp-button" class="min-h-[120px]"></div>

                    <div id="pp-error" class="hidden p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-2">
                        <p class="font-bold">No se pudo inicializar la Cajita de Pagos en este dominio.</p>
                        <p>Verifica que el dominio actual coincida con el Dominio Web autorizado en Payphone Developers o recarga el formulario.</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[11px] text-slate-500">
                        <span>⏱️ Este formulario tiene vigencia de 10 minutos.</span>
                        <a href="{{ $retryUrl }}" class="font-bold text-brand-primary hover:underline">
                            ↻ Recargar Cajita de Pagos
                        </a>
                    </div>
                @else
                    <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 space-y-3">
                        <div class="flex items-start gap-3">
                            <span class="text-2xl">⚙️</span>
                            <div class="space-y-1">
                                <h2 class="text-sm font-extrabold text-amber-950">Credenciales de Payphone pendientes de configurar</h2>
                                <p class="text-xs text-amber-900 leading-relaxed">
                                    Tu cita <strong>#{{ $appointment->code }}</strong> quedó reservada correctamente. Para habilitar la Cajita de Pagos en línea en este servidor, configura las variables <code>PAYPHONE_TOKEN</code> y <code>PAYPHONE_STORE_ID</code> en el archivo <code>.env</code> con tus credenciales de Payphone Developers.
                                </p>
                            </div>
                        </div>
                        <div class="pt-2 flex flex-wrap gap-2">
                            @auth
                                <a href="{{ route('patient.appointment.show', $appointment) }}" class="px-4 py-2 rounded-xl bg-brand-primary text-white font-bold text-xs hover:bg-brand-primary-dark transition-colors">
                                    Pagar con Transferencia / DataLink en Mi Portal
                                </a>
                            @endauth
                            <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl bg-white border border-amber-300 text-amber-900 font-bold text-xs hover:bg-amber-100/60 transition-colors">
                                Volver al Inicio
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right: Appointment Summary -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Resumen de tu Reserva</h3>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Código de Cita</span>
                        <span class="font-mono font-bold text-slate-900">#{{ $appointment->code }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Paciente</span>
                        <span class="font-bold text-slate-900 text-right">{{ $appointment->patient?->full_name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Especialidad</span>
                        <span class="font-bold text-slate-900 text-right">{{ $appointment->specialty?->name ?? 'General' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Profesional</span>
                        <span class="font-bold text-slate-900 text-right">{{ $appointment->doctor?->user?->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Fecha y Hora</span>
                        <span class="font-bold text-brand-primary text-right">{{ $appointment->start_at?->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between pt-2 text-sm">
                        <span class="font-bold text-slate-700">Total</span>
                        <span class="font-black text-brand-primary">${{ number_format((float) $appointment->price, 2) }} USD</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-[11px] text-slate-600 leading-relaxed">
                    Al completar el pago en Payphone serás redirigido automáticamente para confirmar tu turno y enviarte el comprobante a tu correo.
                </div>

                <div class="pt-1 flex flex-col gap-2">
                    @auth
                        <a href="{{ route('patient.appointment.show', $appointment) }}" class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs text-center transition-colors">
                            Ver detalle o cambiar método de pago
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

@if($isConfigured && $boxConfig)
<script>
    window.addEventListener('DOMContentLoaded', function () {
        const loadingEl = document.getElementById('pp-loading');
        const errorEl = document.getElementById('pp-error');
        const config = {{ \Illuminate\Support\Js::from($boxConfig) }};

        function initPayphoneBox() {
            if (typeof window.PPaymentButtonBox === 'undefined') {
                return false;
            }
            try {
                if (loadingEl) loadingEl.classList.add('hidden');
                window.ppb = new window.PPaymentButtonBox(config).render('pp-button');
                return true;
            } catch (e) {
                console.error('Error inicializando Payphone Cajita de Pagos:', e);
                if (loadingEl) loadingEl.classList.add('hidden');
                if (errorEl) errorEl.classList.remove('hidden');
                return true;
            }
        }

        if (!initPayphoneBox()) {
            let attempts = 0;
            const timer = setInterval(function () {
                attempts++;
                if (initPayphoneBox() || attempts >= 40) {
                    clearInterval(timer);
                    if (typeof window.PPaymentButtonBox === 'undefined') {
                        if (loadingEl) loadingEl.classList.add('hidden');
                        if (errorEl) errorEl.classList.remove('hidden');
                    }
                }
            }, 150);
        }
    });
</script>
@endif
@endsection
