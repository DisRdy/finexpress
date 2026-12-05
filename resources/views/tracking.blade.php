@extends('layouts.main')

@section('title', 'Tracking — FIN Express | Lacak Pengiriman Anda')

@section('content')
    <!-- Page Header / Hero Banner -->
    <section class="relative overflow-hidden bg-fin-navy text-white py-16 sm:py-20 lg:py-24">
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

    <!-- Tracking Form & Result Section -->
    <section class="py-14 sm:py-20 bg-fin-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="bg-white rounded-2xl p-6 sm:p-10 shadow-lg shadow-slate-200/70 border border-slate-200/80">
                <h2 class="text-2xl font-extrabold text-fin-navy">Masukkan Nomor Resi</h2>
                <p class="mt-2 text-sm text-slate-600">Masukkan nomor resi pengiriman Anda (contoh: <span class="font-semibold text-fin-charcoal">FN-2000 123456</span>) untuk melihat posisi paket.</p>

                <form action="{{ route('tracking') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">
                    <label for="tracking-number" class="sr-only">Nomor Resi</label>
                    <input id="tracking-number"
                           name="resi"
                           type="text"
                           required
                           value="{{ $resi }}"
                           placeholder="Masukkan nomor resi Anda..."
                           class="flex-1 rounded-xl border-slate-200 bg-fin-surface px-5 py-4 text-sm sm:text-base text-fin-charcoal placeholder-slate-400 focus:border-fin-navy focus:ring-fin-navy">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-fin-red px-8 py-4 text-sm sm:text-base font-semibold text-white hover:bg-fin-red-dark transition-all duration-200 group">
                        <span>Cek Resi</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>

                @if ($resi !== '' && $shipment)
                    <!-- Shipment Summary -->
                    <div class="mt-10 pt-8 border-t border-slate-200 space-y-8">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Resi</p>
                            <h3 class="text-2xl font-extrabold text-fin-navy mt-0.5">{{ $shipment->tracking_number }}</h3>
                        </div>

                        <!-- Route & Details Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 rounded-2xl bg-fin-surface p-5 border border-slate-200/70">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Asal &rarr; Tujuan</p>
                                <p class="mt-1 text-sm font-bold text-fin-charcoal">
                                    {{ $shipment->sender_city ?: 'Denpasar' }} &rarr; {{ $shipment->receiver_city ?: '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Layanan</p>
                                <p class="mt-1 text-sm font-bold text-fin-navy uppercase">
                                    {{ $shipment->service_type ?: '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pengirim / Penerima</p>
                                <p class="mt-1 text-sm font-semibold text-fin-charcoal truncate">{{ $shipment->sender_name ?: '-' }}</p>
                                <p class="text-xs text-slate-500 truncate">Kepada: {{ $shipment->receiver_name ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Detail Paket</p>
                                <p class="mt-1 text-sm font-semibold text-fin-charcoal">
                                    {{ $shipment->weight ? $shipment->weight.' kg' : '-' }}
                                    @if ($shipment->pieces)
                                        &bull; {{ $shipment->pieces }} koli
                                    @endif
                                </p>
                                @if ($shipment->package_description)
                                    <p class="text-xs text-slate-500 truncate">{{ $shipment->package_description }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Tracking History Timeline -->
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wider text-fin-navy mb-5">Riwayat Perjalanan Paket</h4>

                            @if ($shipment->histories->isNotEmpty())
                                <div class="relative pl-6 border-l-2 border-slate-200 space-y-6">
                                    @foreach ($shipment->histories as $index => $history)
                                        <div class="relative">
                                            <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full border-2 border-white {{ $index === 0 ? 'bg-fin-red ring-4 ring-fin-red/20' : 'bg-fin-navy' }}"></span>
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                                <p class="text-sm font-bold {{ $index === 0 ? 'text-fin-red' : 'text-fin-navy' }}">
                                                    {{ ucwords(str_replace('_', ' ', $history->status)) }}
                                                    @if ($history->location)
                                                        <span class="text-fin-charcoal font-semibold">&mdash; {{ $history->location }}</span>
                                                    @endif
                                                </p>
                                                <time class="text-xs text-slate-500">
                                                    {{ $history->tracked_at?->format('d M Y, H:i') }}
                                                </time>
                                            </div>
                                            @if ($history->description)
                                                <p class="mt-1 text-sm text-slate-600">{{ $history->description }}</p>
                                            @endif
                                            @if ($history->proof_url)
                                                <a href="{{ $history->proof_url }}" target="_blank" rel="noopener noreferrer"
                                                   class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-fin-navy hover:text-fin-red">
                                                    <span>Lihat Bukti Pengiriman</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                </a>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl bg-fin-surface border border-slate-200/70 p-5 text-sm text-slate-600">
                                    Status saat ini: <strong class="text-fin-navy">{{ $shipment->statusLabel() }}</strong>.
                                    @if ($shipment->shipped_at)
                                        Dikirim pada {{ $shipment->shipped_at->format('d M Y, H:i') }}.
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @elseif ($resi !== '')
                    <div class="mt-8 rounded-xl border border-fin-red/20 bg-red-50/60 p-6">
                        <p class="text-sm font-bold text-fin-red">Nomor Resi "{{ $resi }}" Tidak Ditemukan</p>
                        <p class="mt-1 text-sm text-slate-600">
                            Pastikan nomor resi yang Anda masukkan sudah benar. Untuk bantuan langsung, silakan hubungi Customer Care kami di
                            <a href="https://wa.me/6281337537671" target="_blank" rel="noopener noreferrer" class="font-semibold text-fin-navy hover:text-fin-red underline">+6281337537671</a>.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
