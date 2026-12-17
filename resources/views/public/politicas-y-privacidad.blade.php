@extends('layouts.app')

@section('title', 'Política de Privacidad y Avisos de Tratamiento de Datos Personales — ' . config('branding.client_name', 'Clínica Sur Hospital'))
@section('meta_description', 'Política de Privacidad y Avisos de Tratamiento de Datos Personales de GALPE S.A. / Clínica Sur Hospital (LOPDP Ecuador).')

@section('content')
<div class="bg-[#F7F8FC] min-h-screen">
    <!-- Hero Header -->
    <section class="bg-gradient-to-br from-brand-primary via-[#023873] to-slate-900 text-white py-10 sm:py-12 relative overflow-hidden">
        <div class="absolute -right-24 -top-24 w-72 h-72 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-24 -bottom-24 w-72 h-72 bg-brand-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2.5 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold uppercase tracking-wider text-blue-100">
                    <span aria-hidden="true">🔑</span>
                    <span>Agente de Protección de Datos &bull; LOPDP Ecuador</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Política de Privacidad y Avisos de Tratamiento de Datos Personales
                </h1>
                <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                    Información oficial del delegado y agente de protección de datos personales de <strong>GALPE S.A.</strong> ({{ config('branding.client_name', 'Clínica Sur Hospital') }}).
                </p>
            </div>

            <div class="shrink-0">
                <a href="https://politicasdeprivacidad.com/politicas/surhospital" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-brand-primary hover:bg-blue-50 font-bold text-xs shadow-sm transition-colors">
                    <span>Abrir portal en nueva pestaña</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Embedded Portal Content -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <iframe
                src="https://politicasdeprivacidad.com/politicas/surhospital"
                title="Política de Privacidad y Avisos de Tratamiento de Datos Personales - GALPE S.A. / Clínica Sur Hospital"
                class="w-full min-h-[1150px] sm:min-h-[1400px] border-0 bg-[#f5f5f5]"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold transition-colors shadow-2xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Volver al Inicio</span>
            </a>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('privacy.policy') }}" class="text-brand-primary font-semibold hover:underline">
                    Ver resumen institucional y Cookies
                </a>
                <span class="text-slate-300" aria-hidden="true">|</span>
                <a href="https://politicasdeprivacidad.com/politicas/surhospital" target="_blank" rel="noopener noreferrer" class="text-brand-primary font-semibold hover:underline">
                    Fuente oficial: politicasdeprivacidad.com
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
