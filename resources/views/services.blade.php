@extends('layouts.main')

@section('title', 'Services — FIN Express | Solusi Pengiriman Lokal, Domestik & Internasional')

@section('content')
    <!-- Page Header / Hero Banner -->
    <section class="relative overflow-hidden bg-fin-navy text-white py-20 lg:py-24">
        <!-- Logistics Fleet Background Visual + Gradient Overlay -->
        <div class="absolute inset-0 bg-cover bg-center opacity-25"
             style="background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-fin-navy-dark via-fin-navy/90 to-fin-red/40"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm font-medium text-slate-300 mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span>/</span>
                <span class="text-white font-semibold">Services</span>
            </nav>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">Services</h1>
            <p class="mt-4 text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                Solusi pengiriman terpadu dari Bali ke seluruh Indonesia hingga mancanegara — dirancang untuk kecepatan, keamanan, dan efisiensi biaya bisnis maupun personal Anda.
            </p>
        </div>
    </section>

    <!-- Section 1: Our Local Delivery Services (ANTRE, BEST, LAGAS) -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12 reveal">
                <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Our Local Delivery Services</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-fin-navy">Layanan Pengiriman Lokal</h2>
                <p class="mt-3 text-slate-600">Pilihan layanan kurir lokal yang fleksibel sesuai urgensi dan anggaran pengiriman Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- ANTRE -->
                <div class="reveal group rounded-2xl border border-slate-200/80 bg-white p-8 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-slate-200/60 hover:border-fin-navy/30">
                    <div class="w-12 h-12 rounded-xl bg-fin-navy/10 text-fin-navy flex items-center justify-center mb-6 group-hover:bg-fin-navy group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-fin-navy">ANTRE</h3>
                    <p class="text-xs font-semibold uppercase tracking-wider text-fin-red mt-1">Antaran Reguler</p>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Layanan pengiriman reguler dengan tarif hemat dan efisien untuk dokumen maupun paket harian dengan estimasi waktu terukur.
                    </p>
                </div>

                <!-- BEST -->
                <div class="reveal group rounded-2xl border-2 border-fin-red/20 bg-white p-8 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-fin-red/10 hover:border-fin-red">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 rounded-xl bg-fin-red/10 text-fin-red flex items-center justify-center group-hover:bg-fin-red group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-fin-red/10 text-fin-red text-xs font-bold">Next-Day</span>
                    </div>
                    <h3 class="text-xl font-bold text-fin-navy">BEST</h3>
                    <p class="text-xs font-semibold uppercase tracking-wider text-fin-red mt-1">Besok Sampai Tujuan</p>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Layanan pengiriman cepat dengan estimasi sampai keesokan harinya (next-day delivery) untuk paket prioritas Anda.
                    </p>
                </div>

                <!-- LAGAS -->
                <div class="reveal group rounded-2xl border border-slate-200/80 bg-white p-8 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-slate-200/60 hover:border-fin-navy/30">
                    <div class="w-12 h-12 rounded-xl bg-fin-navy/10 text-fin-navy flex items-center justify-center mb-6 group-hover:bg-fin-navy group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-fin-navy">LAGAS</h3>
                    <p class="text-xs font-semibold uppercase tracking-wider text-fin-red mt-1">Langsung Sampai</p>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Layanan kurir dalam kota (city courier) dengan pengiriman instan/same-day yang cepat, aman, dan langsung sampai.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Domestic & International Delivery Services -->
    <section id="freight-global" class="relative py-20 bg-fin-surface overflow-hidden">
        <!-- Subtle Dot-Map Pattern Accent -->
        <div class="pointer-events-none absolute inset-0 opacity-[0.06]"
             style="background-image: radial-gradient(#0B4F7A 1.5px, transparent 1.5px); background-size: 20px 20px;"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 reveal">
                <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Global &amp; Nationwide</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-fin-navy">Domestic &amp; International Delivery Services</h2>
                <p class="mt-3 text-slate-600">Jaringan pengiriman terintegrasi untuk menjangkau seluruh kota di Indonesia dan destinasi internasional.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Domestic -->
                <div class="reveal group rounded-2xl bg-white border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="h-52 overflow-hidden bg-slate-200">
                        <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=800&q=80"
                             alt="Domestic Delivery"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-7">
                        <h3 class="text-xl font-bold text-fin-navy">Domestic</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Pengiriman door-to-door ke seluruh kota di Indonesia melalui jalur udara, laut, dan darat dengan pelacakan akurat.
                        </p>
                    </div>
                </div>

                <!-- International -->
                <div class="reveal group rounded-2xl bg-white border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="h-52 overflow-hidden bg-slate-200">
                        <img src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=800&q=80"
                             alt="International Delivery"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-7">
                        <h3 class="text-xl font-bold text-fin-navy">International</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Pengiriman kargo dan dokumen ke mancanegara dengan dukungan pengurusan kepabeanan (customs clearance) yang andal.
                        </p>
                    </div>
                </div>

                <!-- Contact Support -->
                <div class="reveal group rounded-2xl bg-white border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="h-52 overflow-hidden bg-slate-200">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=800&q=80"
                             alt="Contact Support"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-7">
                        <h3 class="text-xl font-bold text-fin-navy">Contact Support</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Layanan bantuan dan konsultasi pengiriman langsung bersama tim spesialis logistik kami untuk solusi terbaik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Features (Navy Contrast + Subtle Dot Pattern) -->
    <section class="relative py-20 bg-fin-navy text-white overflow-hidden">
        <div class="pointer-events-none absolute inset-0 opacity-10"
             style="background-image: radial-gradient(#FFFFFF 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12 reveal">
                <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Features</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Keunggulan Layanan Kami</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="reveal rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-6 hover:border-fin-red/60 transition-colors">
                    <div class="w-11 h-11 rounded-xl bg-fin-red text-white flex items-center justify-center mb-5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white leading-snug">International Service Coverage &amp; Reliable Custom</h3>
                    <p class="mt-2 text-xs text-slate-300 leading-relaxed">Jangkauan global dengan proses kepabeanan yang tertib dan terpercaya.</p>
                </div>

                <div class="reveal rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-6 hover:border-fin-red/60 transition-colors">
                    <div class="w-11 h-11 rounded-xl bg-fin-red text-white flex items-center justify-center mb-5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white leading-snug">Real-Time Tracking System</h3>
                    <p class="mt-2 text-xs text-slate-300 leading-relaxed">Pantau status pengiriman Anda secara transparan kapan saja.</p>
                </div>

                <div class="reveal rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-6 hover:border-fin-red/60 transition-colors">
                    <div class="w-11 h-11 rounded-xl bg-fin-red text-white flex items-center justify-center mb-5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white leading-snug">Customer Service &amp; Complaint Management</h3>
                    <p class="mt-2 text-xs text-slate-300 leading-relaxed">Penanganan pertanyaan dan keluhan yang cepat serta solutif.</p>
                </div>

                <div class="reveal rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-6 hover:border-fin-red/60 transition-colors">
                    <div class="w-11 h-11 rounded-xl bg-fin-red text-white flex items-center justify-center mb-5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white leading-snug">For Regular Prices, Premium Services</h3>
                    <p class="mt-2 text-xs text-slate-300 leading-relaxed">Tarif kompetitif dengan standar kualitas layanan terbaik.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4: Customer Services CTA Banner -->
    <section id="customer-services" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal rounded-3xl bg-fin-surface border border-slate-200/80 p-8 sm:p-12 shadow-sm"
                 x-data="{
                    topic: 'Layanan Pengiriman Lokal (ANTRE / BEST / LAGAS)',
                    get whatsappUrl() {
                        const text = `Halo FIN Express, saya ingin bertanya mengenai: ${this.topic}`;
                        return `https://wa.me/6281337537671?text=${encodeURIComponent(text)}`;
                    }
                 }">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <!-- Left: Interactive Dropdown + ASK NOW -->
                    <div class="lg:col-span-7 space-y-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Need Assistance?</span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-fin-navy">Customer Services</h2>
                        <p class="text-slate-600 text-sm sm:text-base">
                            Pilih topik layanan yang ingin Anda tanyakan, lalu klik <strong>ASK NOW</strong> untuk terhubung langsung dengan tim kami.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            <label for="cs-topic" class="sr-only">Pilih Topik Layanan</label>
                            <select id="cs-topic"
                                    x-model="topic"
                                    class="flex-1 rounded-xl border-slate-200 bg-white px-4 py-3.5 text-sm font-medium text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                <option value="Layanan Pengiriman Lokal (ANTRE / BEST / LAGAS)">Layanan Pengiriman Lokal (ANTRE / BEST / LAGAS)</option>
                                <option value="Pengiriman Domestik (Seluruh Indonesia)">Pengiriman Domestik (Seluruh Indonesia)</option>
                                <option value="Pengiriman Internasional & Customs">Pengiriman Internasional &amp; Customs</option>
                                <option value="Permintaan Pick Up / Penjemputan Paket">Permintaan Pick Up / Penjemputan Paket</option>
                                <option value="Cek Resi & Keluhan Pengiriman">Cek Resi &amp; Keluhan Pengiriman</option>
                            </select>
                            <a :href="whatsappUrl"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-fin-red px-7 py-3.5 text-sm font-bold uppercase tracking-wider text-white hover:bg-fin-red-dark transition-all duration-200 shadow-md shadow-fin-red/20 group">
                                <span>ASK NOW</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Right: Quick Contact Info -->
                    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fin-navy/10 text-fin-navy flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Customer Care</p>
                                <p class="text-sm font-bold text-fin-navy mt-0.5">+6281337537671 (WhatsApp)</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fin-red/10 text-fin-red flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Call Center</p>
                                <p class="text-sm font-bold text-fin-navy mt-0.5">0361-756971</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fin-navy/10 text-fin-navy flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Customer Email</p>
                                <p class="text-sm font-bold text-fin-navy mt-0.5 break-all">fxpcsdps@finexpress.co.id</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
