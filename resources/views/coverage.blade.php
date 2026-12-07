@extends('layouts.main')

@section('title', 'Coverage — FIN Express | Bali, Domestic & Worldwide Shipping')

@section('content')
    <!-- Page Header / Hero Banner -->
    <section class="relative overflow-hidden bg-fin-navy text-white py-20 lg:py-24">
        <div class="absolute inset-0 bg-cover bg-center opacity-25"
             style="background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-fin-navy-dark via-fin-navy/90 to-fin-red/40"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <nav class="flex items-center gap-2 text-xs sm:text-sm font-medium text-slate-300 mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span>/</span>
                <span class="text-white font-semibold">Coverage</span>
            </nav>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">Service Coverage</h1>
            <p class="mt-4 text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                FIN Express shipping coverage spans across Bali, major cities throughout Indonesia, and international destinations worldwide.
            </p>
        </div>
    </section>

    <!-- Coverage Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Bali City Courier -->
                <div class="reveal rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-fin-red">Bali Area</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-fin-navy">Bali City Courier</h2>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Fast inter-area delivery across Bali — covering Denpasar, Badung, Gianyar, Tabanan, as well as tourist and business districts with experienced local couriers.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-fin-red hover:text-fin-red-dark transition-colors">
                        <span>Check Bali Areas</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Domestic Courier Services -->
                <div class="reveal rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-fin-red">All of Indonesia</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-fin-navy">Domestic Courier Services</h2>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Door-to-door shipping network from Bali to major cities and regions across the Indonesian archipelago via integrated air, sea, and land routes.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-fin-red hover:text-fin-red-dark transition-colors">
                        <span>Domestic Inquiry</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Worldwide Courier Services -->
                <div class="reveal rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-fin-red">International</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-fin-navy">Worldwide Courier Services</h2>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Document and parcel delivery to countries across Asia, Europe, America, and Australia supported by professional customs clearance.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-fin-red hover:text-fin-red-dark transition-colors">
                        <span>Ship Worldwide</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
