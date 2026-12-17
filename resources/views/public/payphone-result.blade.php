@extends('layouts.app')

@section('title', ($approved ? 'Pago Confirmado Payphone' : 'Estado de Pago Payphone') . ' — ' . config('branding.app_name', 'SurHospital Citas'))

@section('content')
<div class="bg-[#F7F8FC] min-h-[78vh] py-10 sm:py-16 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="max-w-lg w-full bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/50 p-6 sm:p-8 text-center space-y-6 animate-fadeIn">
        @if($approved)
            <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <div class="space-y-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-extrabold uppercase tracking-wider">
                    Payphone &bull; Transacción Aprobada
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900">¡Pago Confirmado con Éxito!</h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ $confirmation['message'] ?? 'Tu pago fue validado y tu cita médica quedó confirmada automáticamente.' }}
                </p>
            </div>

            @php
                $payload = $confirmation['payload'] ?? [];
            @endphp

            @if($appointment)
                <div class="bg-slate-50 rounded-2xl border border-slate-200/80 p-4 sm:p-5 text-left space-y-2.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Código de Cita:</span>
                        <span class="font-mono font-bold text-slate-900">#{{ $appointment->code }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Especialidad / Médico:</span>
                        <span class="font-bold text-slate-900 text-right">{{ $appointment->specialty?->name }} &bull; {{ $appointment->doctor?->user?->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Fecha y Hora:</span>
                        <span class="font-bold text-brand-primary">{{ $appointment->start_at?->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-200/70">
                        <span class="text-slate-500">Monto Pagado:</span>
                        <span class="font-black text-emerald-700">${{ number_format((float) ($payment?->amount ?? $appointment->price), 2) }} USD</span>
                    </div>
                    @if(!empty($payload['authorizationCode']))
                        <div class="flex justify-between">
                            <span class="text-slate-500">Código de Autorización:</span>
                            <span class="font-mono font-bold text-slate-800">{{ $payload['authorizationCode'] }}</span>
                        </div>
                    @endif
                    @if(!empty($payload['cardBrand']))
                        <div class="flex justify-between">
                            <span class="text-slate-500">Medio / Tarjeta:</span>
                            <span class="font-semibold text-slate-800">{{ $payload['cardBrand'] }} {{ $payload['lastDigits'] ?? '' }}</span>
                        </div>
                    @endif
                </div>
            @endif
        @else
            <div class="w-20 h-20 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto shadow-lg shadow-rose-500/15">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>

            <div class="space-y-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-extrabold uppercase tracking-wider">
                    Payphone &bull; Pago No Completado
                </span>
                <h1 class="text-2xl font-black text-slate-900">No se confirmó el pago</h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ $confirmation['message'] ?? 'La transacción fue cancelada o no pudo ser aprobada.' }}
                </p>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            @if(! $approved && ! empty($retryUrl))
                <a href="{{ $retryUrl }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs sm:text-sm shadow-md transition-all">
                    ↻ Reintentar Pago con Payphone
                </a>
            @endif

            @auth
                @if($appointment)
                    <a href="{{ route('patient.appointment.show', $appointment) }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-brand-primary hover:bg-brand-primary-dark text-white font-bold text-xs sm:text-sm shadow-md shadow-brand-primary/20 transition-all">
                        Ver Mi Cita en el Portal
                    </a>
                @else
                    <a href="{{ route('patient.dashboard') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-brand-primary hover:bg-brand-primary-dark text-white font-bold text-xs sm:text-sm shadow-md shadow-brand-primary/20 transition-all">
                        Ir a Mi Portal
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-brand-primary hover:bg-brand-primary-dark text-white font-bold text-xs sm:text-sm shadow-md shadow-brand-primary/20 transition-all">
                    Ingresar a Mi Portal
                </a>
            @endauth

            <a href="{{ route('home') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition-all">
                Volver al Inicio
            </a>
        </div>
    </div>
</div>
@endsection
