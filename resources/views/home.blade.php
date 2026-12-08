@extends('layouts.main')

@section('title', 'FIN Express — Passion for Perfection | Trusted Courier & Cargo')

@section('content')
    <!-- 1. Hero Section (Solid, Modern, No Carousel) -->
    <section id="home" class="relative overflow-hidden bg-gradient-to-br from-fin-surface via-white to-slate-50 border-t border-slate-200/70 pt-10 pb-14 sm:pt-14 sm:pb-20 lg:pt-20 lg:pb-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left Content -->
                <div class="lg:col-span-7 space-y-6 reveal">
                    <div class="w-14 h-1 bg-fin-red rounded-full"></div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-fin-charcoal leading-[1.1]">
                        Passion for <span class="text-fin-red">Perfection</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Trusted courier, expedition, and cargo services from Bali to all of Indonesia and worldwide. Fast, safe, and fully tracked for your personal and business needs.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('tracking') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-fin-red text-white font-semibold text-sm sm:text-base shadow-md shadow-fin-red/20 hover:bg-fin-red-dark hover:-translate-y-0.5 transition-all duration-200 group">
                            <span>Track Package</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl border-2 border-fin-navy text-fin-navy font-semibold text-sm sm:text-base hover:bg-fin-navy hover:text-white transition-all duration-200">
                            <span>Contact Us</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Quick Tracking Box -->
                <div class="lg:col-span-5 reveal">
                    <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-xl shadow-slate-200/70 border border-slate-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-fin-navy/10 text-fin-navy flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-fin-navy">Quick Tracking</h2>
                                <p class="text-xs text-slate-500">Check your shipment status instantly</p>
                            </div>
                        </div>

                        <form action="{{ route('tracking') }}" method="GET" class="space-y-3">
                            <div>
                                <label for="quick-tracking-input" class="sr-only">Tracking Number</label>
                                <input id="quick-tracking-input"
                                       name="resi"
                                       type="text"
                                       required
                                       placeholder="Enter tracking number (e.g. FN-2000 080878)"
                                       class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3.5 text-sm text-fin-charcoal placeholder-slate-400 focus:border-fin-navy focus:ring-fin-navy">
                            </div>
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-fin-navy px-5 py-3.5 text-sm font-semibold text-white hover:bg-fin-navy-dark transition-all duration-200 group">
                                <span>Track Now</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </form>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 sm:gap-4 text-xs text-slate-500">
                            <span>Pick Up Service Available</span>
                            <span class="font-semibold text-fin-red">Bali &amp; All of Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Domestic & International Freight Services (Navy/Red Contrast) -->
    <section id="freight" class="py-20 bg-fin-navy text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12 reveal">
                <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Freight Solutions</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Domestic &amp; International Freight Services</h2>
                <p class="mt-3 text-slate-300">Integrated cargo solutions via air, sea, and land for business scale and large shipments.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Air Freight -->
                <div class="reveal group rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-8 hover:border-white/30 hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-fin-red text-white flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Air Freight</h3>
                    <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                        High-speed air cargo delivery for urgent inter-island needs and international export-import shipments.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-slate-200 transition-colors group">
                        <span>Request a Quote</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Sea Freight -->
                <div class="reveal group rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-8 hover:border-white/30 hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-fin-red text-white flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                            <path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/>
                            <path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/>
                            <path d="M12 10v4"/>
                            <path d="M12 2v3"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Sea Freight</h3>
                    <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                        Cost-efficient FCL &amp; LCL sea cargo services for high-volume shipments to all destination ports.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-slate-200 transition-colors group">
                        <span>Request a Quote</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Land Freight / Trucking -->
                <div class="reveal group rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-8 hover:border-white/30 hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-fin-red text-white flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
                            <path d="M15 18H9"/>
                            <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/>
                            <circle cx="17" cy="18" r="2"/>
                            <circle cx="7" cy="18" r="2"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Land Freight / Trucking</h3>
                    <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                        Flexible land fleet for inter-city and inter-province cargo distribution with scheduled and safe departures.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-slate-200 transition-colors group">
                        <span>Request a Quote</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Why Choose Us / Features + Animated Counter -->
    <section id="why-us" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-6 reveal">
                    <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Why Choose Us</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-fin-navy">The FIN Express Advantage</h2>
                    <p class="text-slate-600 leading-relaxed">
                        We combine operational precision, safe handling, and responsive customer service in every single shipment.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                        <div class="p-5 rounded-xl bg-fin-surface border border-slate-100">
                            <h3 class="font-bold text-fin-navy">On-Time Speed</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Scheduled routes to keep delivery estimates accurate.</p>
                        </div>
                        <div class="p-5 rounded-xl bg-fin-surface border border-slate-100">
                            <h3 class="font-bold text-fin-navy">Guaranteed Safety</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Professional handling from pick up to final delivery.</p>
                        </div>
                        <div class="p-5 rounded-xl bg-fin-surface border border-slate-100">
                            <h3 class="font-bold text-fin-navy">Wide Coverage</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Serving Bali, all of Indonesia, and worldwide destinations.</p>
                        </div>
                        <div class="p-5 rounded-xl bg-fin-surface border border-slate-100">
                            <h3 class="font-bold text-fin-navy">Customer Support</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Responsive support team ready to assist your needs.</p>
                        </div>
                    </div>
                </div>

                <!-- Animated Counter Stats -->
                <div class="lg:col-span-6 grid grid-cols-2 gap-4 sm:gap-6 reveal">
                    <div class="rounded-2xl bg-fin-surface border border-slate-200/70 p-5 sm:p-8 text-center">
                        <div class="text-2xl sm:text-4xl font-extrabold text-fin-red counter" data-target="15000" data-suffix="+">0</div>
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-fin-navy">Packages Delivered</p>
                    </div>
                    <div class="rounded-2xl bg-fin-surface border border-slate-200/70 p-5 sm:p-8 text-center">
                        <div class="text-2xl sm:text-4xl font-extrabold text-fin-navy counter" data-target="34" data-suffix="+">0</div>
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-fin-navy">Provinces Covered</p>
                    </div>
                    <div class="rounded-2xl bg-fin-surface border border-slate-200/70 p-5 sm:p-8 text-center">
                        <div class="text-2xl sm:text-4xl font-extrabold text-fin-navy counter" data-target="99" data-suffix="%">0</div>
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-fin-navy">Safety Rate</p>
                    </div>
                    <div class="rounded-2xl bg-fin-surface border border-slate-200/70 p-5 sm:p-8 text-center">
                        <div class="text-2xl sm:text-4xl font-extrabold text-fin-red counter" data-target="24" data-suffix="/7">0</div>
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-fin-navy">Shipment Monitoring</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
