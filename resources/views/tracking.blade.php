@extends('layouts.main')

@section('title', 'Tracking — FIN Express | Track Your Shipment')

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
                Monitor the real-time location and latest status of your package using your FIN Express tracking number.
            </p>
        </div>
    </section>

    <!-- Tracking Form & Result Section -->
    <section class="py-14 sm:py-20 bg-fin-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="bg-white rounded-2xl p-6 sm:p-10 shadow-lg shadow-slate-200/70 border border-slate-200/80"
                 x-data="{ loading: false }">
                <h2 class="text-2xl font-extrabold text-fin-navy">Enter Tracking Number</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Enter your shipment tracking number (e.g. <span class="font-semibold text-fin-charcoal">FN-2000 12345</span>) to view your package status and journey.
                </p>

                <form action="{{ route('tracking') }}"
                      method="GET"
                      @submit="if ($el.checkValidity()) { loading = true }"
                      class="mt-6 flex flex-col sm:flex-row gap-3">
                    <label for="tracking-number" class="sr-only">Tracking Number</label>
                    <input id="tracking-number"
                           name="resi"
                           type="text"
                           required
                           pattern="[A-Za-z0-9\-\s]+"
                           title="Use only letters, numbers, spaces, or hyphens (e.g. FN-2000 12345)"
                           value="{{ $resi }}"
                           placeholder="FN-2000 12345"
                           class="flex-1 rounded-xl border-slate-200 bg-fin-surface px-5 py-4 text-sm sm:text-base text-fin-charcoal placeholder-slate-400 focus:border-fin-navy focus:ring-fin-navy">
                    <button type="submit"
                            :disabled="loading"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-fin-red px-8 py-4 text-sm sm:text-base font-semibold text-white hover:bg-fin-red-dark disabled:opacity-75 transition-all duration-200 group shrink-0">
                        <span x-show="!loading">Track</span>
                        <span x-show="loading" x-cloak>Tracking...</span>
                        <svg x-show="!loading" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </button>
                </form>

                @if ($resi !== '' && $shipment)
                    <!-- Shipment Summary & Latest Status -->
                    <div class="mt-10 pt-8 border-t border-slate-200 space-y-8">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tracking Number</p>
                                <h3 class="text-2xl font-extrabold text-fin-navy mt-0.5">{{ $shipment->tracking_number }}</h3>
                            </div>
                            <div class="flex flex-col sm:items-end gap-1">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Current Status</span>
                                <span class="inline-flex items-center px-3.5 py-1.5 rounded-lg border text-xs font-bold uppercase {{ $shipment->statusBadgeClass() }}">
                                    {{ $shipment->statusLabel() }}
                                </span>
                            </div>
                        </div>

                        <!-- Route & Details Grid (No phone, email, or full address exposed) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 rounded-2xl bg-fin-surface p-5 sm:p-6 border border-slate-200/70">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Origin &rarr; Destination</p>
                                <p class="mt-1 text-sm font-bold text-fin-charcoal">
                                    {{ $shipment->sender_city ?: 'Denpasar' }} &rarr; {{ $shipment->receiver_city ?: '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Service</p>
                                <p class="mt-1 text-sm font-bold text-fin-navy uppercase">
                                    {{ $shipment->service_type ?: '-' }}
                                </p>
                            </div>
                            @if ($shipment->show_shipper_info)
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Sender</p>
                                    <p class="mt-1 text-sm font-semibold text-fin-charcoal truncate">{{ $shipment->sender_name ?: '-' }}</p>
                                    @if ($shipment->sender_contact_name)
                                        <p class="text-xs text-slate-500 truncate">{{ $shipment->sender_contact_name }}</p>
                                    @endif
                                </div>
                            @endif
                            @if ($shipment->show_receiver_info)
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Receiver</p>
                                    <p class="mt-1 text-sm font-semibold text-fin-charcoal truncate">{{ $shipment->receiver_name ?: '-' }}</p>
                                    @if ($shipment->receiver_contact_person)
                                        <p class="text-xs text-slate-500 truncate">{{ $shipment->receiver_contact_person }}</p>
                                    @endif
                                </div>
                            @endif
                            @if ($shipment->show_shipment_info)
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Courier</p>
                                    <p class="mt-1 text-sm font-semibold text-fin-charcoal">{{ $shipment->courier_name ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Type of Shipment</p>
                                    <p class="mt-1 text-sm font-semibold text-fin-charcoal">{{ $shipment->type_of_shipment ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pickup Date &amp; Time</p>
                                    <p class="mt-1 text-sm font-semibold text-fin-charcoal">
                                        {{ $shipment->pickup_date?->format('d/m/Y') ?: '-' }}
                                        @if ($shipment->pickup_time)
                                            &bull; {{ $shipment->pickup_time }}
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Mode</p>
                                    <p class="mt-1 text-sm font-semibold text-fin-charcoal">{{ $shipment->freight_mode ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Product</p>
                                    <p class="mt-1 text-sm font-semibold text-fin-charcoal truncate">{{ $shipment->package_description ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">QTY &amp; Weight</p>
                                    <p class="mt-1 text-sm font-semibold text-fin-charcoal">
                                        {{ $shipment->quantity ?? '-' }} qty
                                        &bull; {{ $shipment->weight ? $shipment->weight.' kg' : '-' }}
                                    </p>
                                </div>
                                @if ($shipment->comments)
                                    <div class="sm:col-span-2 lg:col-span-3">
                                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Comments</p>
                                        <p class="mt-1 text-sm font-semibold text-fin-charcoal">{{ $shipment->comments }}</p>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <!-- Shipment History Timeline -->
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wider text-fin-navy mb-5">Shipment History</h4>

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
                                                    <span>View Map / Proof</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                </a>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl bg-fin-surface border border-slate-200/70 p-6 text-center text-sm text-slate-600">
                                    No tracking history entries have been recorded for this shipment yet.
                                </div>
                            @endif
                        </div>
                    </div>
                @elseif ($resi !== '')
                    <div class="mt-8 rounded-xl border border-fin-red/20 bg-red-50/60 p-6">
                        <p class="text-sm font-bold text-fin-red">Tracking Number "{{ $resi }}" Not Found</p>
                        <p class="mt-1 text-sm text-slate-600">
                            Please double-check your tracking number. For direct assistance, contact our Customer Care at
                            <a href="https://wa.me/6281337537671" target="_blank" rel="noopener noreferrer" class="font-semibold text-fin-navy hover:text-fin-red underline">+6281337537671</a>.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
