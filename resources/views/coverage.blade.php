@extends('layouts.main')

@section('title', 'Coverage — FIN Express | Jangkauan Pengiriman Bali, Domestik & Internasional')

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
                Jangkauan pengiriman FIN Express mencakup seluruh area Bali, kota-kota besar di Indonesia, hingga berbagai destinasi internasional.
            </p>
        </div>
    </section>

    <!-- Coverage Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Bali City Courier -->
                <div class="reveal rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-fin-red">Area Bali</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-fin-navy">Bali City Courier</h2>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Pengiriman cepat antar wilayah di seluruh Bali — mencakup Denpasar, Badung, Gianyar, Tabanan, hingga area wisata dan kawasan bisnis dengan dukungan kurir lokal berpengalaman.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-fin-red hover:text-fin-red-dark transition-colors">
                        <span>Cek Area Bali</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Domestic Courier Services -->
                <div class="reveal rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-fin-red">Seluruh Indonesia</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-fin-navy">Domestic Courier Services</h2>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Jaringan pengiriman door-to-door dari Bali ke kota-kota besar dan daerah di seluruh Nusantara melalui jalur udara, laut, dan darat yang terintegrasi.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-fin-red hover:text-fin-red-dark transition-colors">
                        <span>Konsultasi Domestik</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Worldwide Courier Services -->
                <div class="reveal rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-fin-red">Internasional</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-fin-navy">Worldwide Courier Services</h2>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Pengiriman dokumen dan paket ke berbagai negara di Asia, Eropa, Amerika, dan Australia dengan dukungan pengurusan kepabeanan yang profesional.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-fin-red hover:text-fin-red-dark transition-colors">
                        <span>Kirim ke Luar Negeri</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
