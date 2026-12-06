@extends('layouts.main')

@section('title', 'FIN Express — Passion for Perfection | Kurir & Kargo Terpercaya')

@section('content')
    <!-- 1. Hero Section (Solid, Modern, Tanpa Carousel) -->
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
                        Layanan kurir, ekspedisi, dan kargo terpercaya dari Bali ke seluruh Indonesia dan mancanegara. Cepat, aman, dan terpantau untuk kebutuhan personal maupun bisnis Anda.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="#tracking" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-fin-red text-white font-semibold text-sm sm:text-base shadow-md shadow-fin-red/20 hover:bg-fin-red-dark hover:-translate-y-0.5 transition-all duration-200 group">
                            <span>Lacak Paket</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                        <a href="#contact" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl border-2 border-fin-navy text-fin-navy font-semibold text-sm sm:text-base hover:bg-fin-navy hover:text-white transition-all duration-200">
                            <span>Hubungi Kami</span>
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
                                <p class="text-xs text-slate-500">Cek status pengiriman Anda secara instan</p>
                            </div>
                        </div>

                        <form action="{{ route('tracking') }}" method="GET" class="space-y-3">
                            <div>
                                <label for="quick-tracking-input" class="sr-only">Nomor Resi</label>
                                <input id="quick-tracking-input"
                                       name="resi"
                                       type="text"
                                       required
                                       placeholder="Masukkan nomor resi (contoh: FN-2000 123456)"
                                       class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3.5 text-sm text-fin-charcoal placeholder-slate-400 focus:border-fin-navy focus:ring-fin-navy">
                            </div>
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-fin-navy px-5 py-3.5 text-sm font-semibold text-white hover:bg-fin-navy-dark transition-all duration-200 group">
                                <span>Lacak Sekarang</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </form>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 sm:gap-4 text-xs text-slate-500">
                            <span>Layanan Pick Up Tersedia</span>
                            <span class="font-semibold text-fin-red">Bali &amp; Seluruh Indonesia</span>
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
                <p class="mt-3 text-slate-300">Solusi kargo terpadu melalui jalur udara, laut, dan darat untuk skala bisnis maupun pengiriman besar.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Air Freight -->
                <div class="reveal group rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-8 hover:border-white/30 hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-fin-red text-white flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Air Freight</h3>
                    <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                        Pengiriman kargo udara berkecepatan tinggi untuk kebutuhan mendesak antar pulau maupun ekspor-impor internasional.
                    </p>
                    <a href="#contact" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-slate-200 transition-colors group">
                        <span>Minta Penawaran</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Sea Freight -->
                <div class="reveal group rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-8 hover:border-white/30 hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-fin-red text-white flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 17l2-2m0 0l7-7 7 7M5 15v4a2 2 0 002 2h10a2 2 0 002-2v-4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Sea Freight</h3>
                    <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                        Layanan kargo laut FCL &amp; LCL yang efisien secara biaya untuk pengiriman volume besar ke seluruh pelabuhan tujuan.
                    </p>
                    <a href="#contact" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-slate-200 transition-colors group">
                        <span>Minta Penawaran</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Land Freight / Trucking -->
                <div class="reveal group rounded-2xl bg-fin-navy-dark/80 border border-white/10 p-8 hover:border-white/30 hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-fin-red text-white flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Land Freight / Trucking</h3>
                    <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                        Armada darat fleksibel untuk distribusi barang antar kota dan antar provinsi dengan jadwal teratur dan aman.
                    </p>
                    <a href="#contact" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-slate-200 transition-colors group">
                        <span>Minta Penawaran</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Why Choose Us / Features + Animated Counter -->
    <section id="why-us" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-6 reveal">
                    <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Why Choose Us</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-fin-navy">Keunggulan Layanan FIN Express</h2>
                    <p class="text-slate-600 leading-relaxed">
                        Kami menggabungkan ketepatan operasional, keamanan penanganan, dan layanan pelanggan yang responsif di setiap pengiriman.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                        <div class="p-5 rounded-xl bg-fin-surface border border-slate-100">
                            <h3 class="font-bold text-fin-navy">Kecepatan Tepat Waktu</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Rute terjadwal untuk menjaga ketepatan estimasi tiba.</p>
                        </div>
                        <div class="p-5 rounded-xl bg-fin-surface border border-slate-100">
                            <h3 class="font-bold text-fin-navy">Keamanan Terjamin</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Penanganan profesional dari pick up hingga serah terima.</p>
                        </div>
                        <div class="p-5 rounded-xl bg-fin-surface border border-slate-100">
                            <h3 class="font-bold text-fin-navy">Jangkauan Luas</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Melayani Bali, seluruh Indonesia, hingga mancanegara.</p>
                        </div>
                        <div class="p-5 rounded-xl bg-fin-surface border border-slate-100">
                            <h3 class="font-bold text-fin-navy">Dukungan Pelanggan</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Tim support responsif siap membantu setiap kebutuhan Anda.</p>
                        </div>
                    </div>
                </div>

                <!-- Animated Counter Stats -->
                <div class="lg:col-span-6 grid grid-cols-2 gap-4 sm:gap-6 reveal">
                    <div class="rounded-2xl bg-fin-surface border border-slate-200/70 p-5 sm:p-8 text-center">
                        <div class="text-2xl sm:text-4xl font-extrabold text-fin-red counter" data-target="15000" data-suffix="+">0</div>
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-fin-navy">Paket Terkirim</p>
                    </div>
                    <div class="rounded-2xl bg-fin-surface border border-slate-200/70 p-5 sm:p-8 text-center">
                        <div class="text-2xl sm:text-4xl font-extrabold text-fin-navy counter" data-target="34" data-suffix="+">0</div>
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-fin-navy">Provinsi Terjangkau</p>
                    </div>
                    <div class="rounded-2xl bg-fin-surface border border-slate-200/70 p-5 sm:p-8 text-center">
                        <div class="text-2xl sm:text-4xl font-extrabold text-fin-navy counter" data-target="99" data-suffix="%">0</div>
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-fin-navy">Tingkat Keamanan</p>
                    </div>
                    <div class="rounded-2xl bg-fin-surface border border-slate-200/70 p-5 sm:p-8 text-center">
                        <div class="text-2xl sm:text-4xl font-extrabold text-fin-red counter" data-target="24" data-suffix="/7">0</div>
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-fin-navy">Monitoring Pengiriman</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
