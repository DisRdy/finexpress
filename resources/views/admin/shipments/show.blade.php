<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Shipment Detail: {{ $shipment->tracking_number }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Informasi lengkap pengiriman dan riwayat perjalanan paket</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.shipments.edit', $shipment) }}"
                   class="px-4 py-2 rounded-xl bg-fin-navy text-white text-xs font-bold hover:bg-fin-navy-dark transition-colors">
                    Edit Shipment
                </a>
                <a href="{{ route('tracking', ['resi' => $shipment->tracking_number]) }}" target="_blank"
                   class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-fin-charcoal hover:bg-slate-50 transition-colors">
                    Public Tracking &rarr;
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Header Summary -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Resi</p>
                    <h3 class="text-2xl font-extrabold text-fin-navy mt-0.5">{{ $shipment->tracking_number }}</h3>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($shipment->service_type)
                        <span class="px-3 py-1.5 rounded-lg bg-fin-navy/10 text-fin-navy text-xs font-bold uppercase">
                            {{ $shipment->service_type }}
                        </span>
                    @endif
                    <span class="px-3.5 py-1.5 rounded-lg border text-xs font-bold uppercase {{ $shipment->statusBadgeClass() }}">
                        {{ $shipment->statusLabel() }}
                    </span>
                </div>
            </div>

            <!-- Shipper & Receiver Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-3">
                    <h4 class="text-sm font-extrabold uppercase tracking-wider text-fin-navy border-b border-slate-100 pb-3">Shipper Information</h4>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Name:</span> <span class="font-bold text-fin-charcoal">{{ $shipment->sender_name ?: '-' }}</span></p>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Phone:</span> {{ $shipment->sender_phone ?: '-' }}</p>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Email:</span> {{ $shipment->sender_email ?: '-' }}</p>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Origin:</span> {{ $shipment->sender_city ?: '-' }}</p>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Address:</span> {{ $shipment->sender_address ?: '-' }}</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-3">
                    <h4 class="text-sm font-extrabold uppercase tracking-wider text-fin-navy border-b border-slate-100 pb-3">Receiver Information</h4>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Name:</span> <span class="font-bold text-fin-charcoal">{{ $shipment->receiver_name ?: '-' }}</span></p>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Phone:</span> {{ $shipment->receiver_phone ?: '-' }}</p>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Email:</span> {{ $shipment->receiver_email ?: '-' }}</p>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Destination:</span> {{ $shipment->receiver_city ?: '-' }}</p>
                    <p class="text-sm"><span class="font-semibold text-slate-500">Address:</span> {{ $shipment->receiver_address ?: '-' }}</p>
                </div>
            </div>

            <!-- Shipment Details -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <h4 class="text-sm font-extrabold uppercase tracking-wider text-fin-navy border-b border-slate-100 pb-3 mb-5">Shipment Information</h4>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 text-sm">
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Service</p>
                        <p class="font-bold text-fin-navy mt-1 uppercase">{{ $shipment->service_type ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Courier</p>
                        <p class="font-semibold text-fin-charcoal mt-1">{{ $shipment->courier_name ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Type of Shipment</p>
                        <p class="font-semibold text-fin-charcoal mt-1">{{ $shipment->type_of_shipment ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Pickup Date / Time</p>
                        <p class="font-semibold text-fin-charcoal mt-1">
                            {{ $shipment->pickup_date?->format('d M Y') ?: '-' }}
                            @if ($shipment->pickup_time) &bull; {{ $shipment->pickup_time }} @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Mode</p>
                        <p class="font-semibold text-fin-charcoal mt-1">{{ $shipment->freight_mode ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Product</p>
                        <p class="font-semibold text-fin-charcoal mt-1">{{ $shipment->package_description ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">QTY</p>
                        <p class="font-semibold text-fin-charcoal mt-1">{{ $shipment->quantity ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Weight</p>
                        <p class="font-semibold text-fin-charcoal mt-1">{{ $shipment->weight ? $shipment->weight.' kg' : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Vendor</p>
                        <p class="font-semibold text-fin-charcoal mt-1">{{ $shipment->carrier_name ?: '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Shipment History Timeline -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <h4 class="text-sm font-extrabold uppercase tracking-wider text-fin-navy mb-6">Shipment History</h4>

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
                                    <time class="text-xs text-slate-500">{{ $history->tracked_at?->format('d M Y, H:i') }}</time>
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
                    <p class="text-sm text-slate-500">No shipment history recorded yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
