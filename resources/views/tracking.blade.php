@extends('layouts.main')

@section('title', 'Tracking — FIN Express | Lacak Pengiriman Anda')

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
                <span class="text-white font-semibold">Tracking</span>
            </nav>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">Track Your Shipment</h1>
            <p class="mt-4 text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                Pantau posisi dan status terkini paket Anda secara real-time menggunakan nomor resi FIN Express.
            </p>
        </div>
    </section>

    <!-- Tracking Form Section -->
    <section class="py-20 bg-fin-surface">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="bg-white rounded-2xl p-6 sm:p-10 shadow-lg shadow-slate-200/70 border border-slate-200/80">
                <h2 class="text-2xl font-extrabold text-fin-navy">Masukkan Nomor Resi</h2>
                <p class="mt-2 text-sm text-slate-600">Masukkan nomor resi pengiriman Anda untuk melihat riwayat perjalanan paket.</p>

                <form action="{{ route('tracking') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">
                    <label for="tracking-number" class="sr-only">Nomor Resi</label>
                    <input id="tracking-number"
                           name="resi"
                           type="text"
                           required
                           value="{{ request('resi') }}"
                           placeholder="Masukkan nomor resi Anda (misal: FIN-882910)..."
                           class="flex-1 rounded-xl border-slate-200 bg-fin-surface px-5 py-4 text-sm sm:text-base text-fin-charcoal placeholder-slate-400 focus:border-fin-navy focus:ring-fin-navy">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-fin-red px-8 py-4 text-sm sm:text-base font-semibold text-white hover:bg-fin-red-dark transition-all duration-200 group">
                        <span>Cek Resi</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>

                @if (request()->filled('resi'))
                    <div class="mt-8 rounded-xl border border-fin-navy/20 bg-fin-navy/5 p-6">
                        <p class="text-xs font-bold uppercase tracking-wider text-fin-red">Hasil Pencarian Resi</p>
                        <p class="mt-1 text-lg font-bold text-fin-navy">{{ request('resi') }}</p>
                        <p class="mt-2 text-sm text-slate-600">
                            Sistem pelacakan resi siap dihubungkan ke database/API pengiriman FIN Express. Untuk bantuan langsung, silakan hubungi Customer Care kami di <a href="https://wa.me/6281337537671" target="_blank" rel="noopener noreferrer" class="font-semibold text-fin-red hover:underline">+6281337537671</a>.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
