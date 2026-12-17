@props([
    'shipments',
])

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <!-- Desktop / Tablet Fit Table (No horizontal scroll) -->
    <div class="hidden md:block w-full">
        <table class="w-full table-fixed divide-y divide-slate-200 text-[11px] xl:text-xs">
            <thead class="bg-fin-surface text-left text-[10px] xl:text-[11px] font-bold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="w-[12.5%] px-2 py-3 align-bottom">Nomor Resi</th>
                    <th class="w-[8.5%] px-1.5 py-3 align-bottom">Tanggal</th>
                    <th class="w-[9.5%] px-1.5 py-3 align-bottom leading-tight">Shipment Categories</th>
                    <th class="w-[10.5%] px-1.5 py-3 align-bottom">Shipper</th>
                    <th class="w-[10.5%] px-1.5 py-3 align-bottom">Receiver</th>
                    <th class="w-[7%] px-1.5 py-3 align-bottom">Origin</th>
                    <th class="w-[8%] px-1.5 py-3 align-bottom">Destination</th>
                    <th class="w-[6.5%] px-1.5 py-3 align-bottom">Courier</th>
                    <th class="w-[8%] px-1.5 py-3 align-bottom">Service</th>
                    <th class="w-[8.5%] px-1.5 py-3 align-bottom">Status</th>
                    <th class="w-[10.5%] px-2 py-3 text-right align-bottom">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($shipments as $shipment)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-2 py-2.5 font-bold text-fin-navy truncate" title="{{ $shipment->tracking_number }}">
                            <a href="{{ route('admin.shipments.show', $shipment) }}" class="hover:text-fin-red">
                                {{ $shipment->tracking_number }}
                            </a>
                        </td>
                        <td class="px-1.5 py-2.5 text-slate-600 whitespace-nowrap">{{ $shipment->created_at?->format('d/m/Y') ?: '-' }}</td>
                        <td class="px-1.5 py-2.5 text-slate-600 truncate" title="{{ $shipment->shipment_category ?: '-' }}">{{ $shipment->shipment_category ?: '-' }}</td>
                        <td class="px-1.5 py-2.5 text-slate-600 truncate" title="{{ $shipment->sender_name ?: '-' }}">{{ $shipment->sender_name ?: '-' }}</td>
                        <td class="px-1.5 py-2.5 text-slate-600 truncate" title="{{ $shipment->receiver_name ?: '-' }}">{{ $shipment->receiver_name ?: '-' }}</td>
                        <td class="px-1.5 py-2.5 text-slate-600 truncate" title="{{ $shipment->sender_city ?: '-' }}">{{ $shipment->sender_city ?: '-' }}</td>
                        <td class="px-1.5 py-2.5 text-slate-600 truncate" title="{{ $shipment->receiver_city ?: '-' }}">{{ $shipment->receiver_city ?: '-' }}</td>
                        <td class="px-1.5 py-2.5 text-slate-600 truncate" title="{{ $shipment->courier_name ?: '-' }}">{{ $shipment->courier_name ?: '-' }}</td>
                        <td class="px-1.5 py-2.5 text-slate-600 truncate" title="{{ $shipment->service_type ?: '-' }}">{{ $shipment->service_type ?: '-' }}</td>
                        <td class="px-1.5 py-2.5">
                            <span class="inline-block max-w-full truncate px-1.5 py-0.5 rounded-md border text-[10px] font-bold align-middle {{ $shipment->statusBadgeClass() }}"
                                  title="{{ $shipment->statusLabel() }}">
                                {{ $shipment->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-2 py-2.5 text-right">
                            <div class="inline-flex flex-wrap justify-end gap-x-1.5 gap-y-0.5">
                                <a href="{{ route('admin.shipments.show', $shipment) }}"
                                   class="text-[11px] font-semibold text-slate-600 hover:text-fin-navy">Detail</a>
                                <a href="{{ route('admin.shipments.edit', $shipment) }}"
                                   class="text-[11px] font-semibold text-fin-navy hover:text-fin-red">Edit</a>
                                <form action="{{ route('admin.shipments.destroy', $shipment) }}" method="POST" class="inline"
                                      onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('open-confirm-modal', { detail: { form: this, message: 'Yakin ingin menghapus resi {{ $shipment->tracking_number }}?' } }));">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] font-semibold text-fin-red hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="px-6 py-10 text-center text-slate-500">No shipments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View (No horizontal scroll) -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse ($shipments as $shipment)
            <div class="p-4 space-y-2.5 text-xs">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <a href="{{ route('admin.shipments.show', $shipment) }}"
                           class="font-bold text-sm text-fin-navy hover:text-fin-red break-all">
                            {{ $shipment->tracking_number }}
                        </a>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $shipment->created_at?->format('d/m/Y') ?: '-' }}</p>
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded-md border text-[11px] font-bold {{ $shipment->statusBadgeClass() }}">
                        {{ $shipment->statusLabel() }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-[11px]">
                    <div class="min-w-0">
                        <span class="text-slate-400 uppercase font-bold block text-[10px]">Service</span>
                        <span class="text-slate-700 truncate block">{{ $shipment->service_type ?: '-' }}</span>
                    </div>
                    <div class="min-w-0">
                        <span class="text-slate-400 uppercase font-bold block text-[10px]">Shipment Categories</span>
                        <span class="text-slate-700 truncate block">{{ $shipment->shipment_category ?: '-' }}</span>
                    </div>
                    <div class="min-w-0">
                        <span class="text-slate-400 uppercase font-bold block text-[10px]">Shipper</span>
                        <span class="text-slate-700 truncate block">{{ $shipment->sender_name ?: '-' }}</span>
                    </div>
                    <div class="min-w-0">
                        <span class="text-slate-400 uppercase font-bold block text-[10px]">Receiver</span>
                        <span class="text-slate-700 truncate block">{{ $shipment->receiver_name ?: '-' }}</span>
                    </div>
                    <div class="min-w-0">
                        <span class="text-slate-400 uppercase font-bold block text-[10px]">Route</span>
                        <span class="text-slate-700 truncate block">{{ $shipment->sender_city ?: '-' }} &rarr; {{ $shipment->receiver_city ?: '-' }}</span>
                    </div>
                    <div class="min-w-0">
                        <span class="text-slate-400 uppercase font-bold block text-[10px]">Courier</span>
                        <span class="text-slate-700 truncate block">{{ $shipment->courier_name ?: '-' }}</span>
                    </div>
                </div>

                <div class="pt-1 flex items-center justify-end gap-3 border-t border-slate-100">
                    <a href="{{ route('admin.shipments.show', $shipment) }}"
                       class="text-xs font-semibold text-slate-600 hover:text-fin-navy">Detail</a>
                    <a href="{{ route('admin.shipments.edit', $shipment) }}"
                       class="text-xs font-semibold text-fin-navy hover:text-fin-red">Edit</a>
                    <form action="{{ route('admin.shipments.destroy', $shipment) }}" method="POST" class="inline"
                          onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('open-confirm-modal', { detail: { form: this, message: 'Yakin ingin menghapus resi {{ $shipment->tracking_number }}?' } }));">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-fin-red hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-6 py-10 text-center text-slate-500 text-xs">No shipments found.</div>
        @endforelse
    </div>

    @if ($shipments->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $shipments->links('vendor.pagination.fin') }}
        </div>
    @endif
</div>
