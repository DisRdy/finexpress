<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-fin-navy leading-tight">All Shipments</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh data pengiriman, status, dan riwayat perjalanan paket</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Search & Filters -->
            <form action="{{ route('admin.shipments.index') }}" method="GET"
                  class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex flex-col lg:flex-row gap-3">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by Nomor Resi (e.g. FN-2000 12345), shipper, receiver..."
                       class="flex-1 rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">

                <select name="category"
                        class="rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                    <option value="">All Categories</option>
                    @foreach (['ANTRE', 'BEST', 'LAGAS', 'WORLDWIDE'] as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>

                <select name="status"
                        class="rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                    <option value="">All Statuses</option>
                    @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                        <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-fin-navy text-white text-sm font-semibold hover:bg-fin-navy-dark transition-colors">
                        Filter
                    </button>
                    @if ($search !== '' || $status !== '' || $category !== '')
                        <a href="{{ route('admin.shipments.index') }}"
                           class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Table -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-fin-surface text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Nomor Resi</th>
                                <th class="px-5 py-3.5">Shipper</th>
                                <th class="px-5 py-3.5">Receiver</th>
                                <th class="px-5 py-3.5">Origin</th>
                                <th class="px-5 py-3.5">Destination</th>
                                <th class="px-5 py-3.5">Courier</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Expected Delivery</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($shipments as $shipment)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4 font-bold text-fin-navy whitespace-nowrap">
                                        <a href="{{ route('admin.shipments.show', $shipment) }}" class="hover:text-fin-red">
                                            {{ $shipment->tracking_number }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600 max-w-[160px] truncate">{{ $shipment->sender_name ?: '-' }}</td>
                                    <td class="px-5 py-4 text-slate-600 max-w-[160px] truncate">{{ $shipment->receiver_name ?: '-' }}</td>
                                    <td class="px-5 py-4 text-slate-600 whitespace-nowrap">{{ $shipment->sender_city ?: '-' }}</td>
                                    <td class="px-5 py-4 text-slate-600 whitespace-nowrap">{{ $shipment->receiver_city ?: '-' }}</td>
                                    <td class="px-5 py-4 text-slate-600 whitespace-nowrap">{{ $shipment->courier_name ?: '-' }}</td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-md border text-xs font-bold {{ $shipment->statusBadgeClass() }}">
                                            {{ $shipment->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                        {{ $shipment->estimated_delivery_at?->format('d M Y') ?: '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap space-x-2.5">
                                        <a href="{{ route('admin.shipments.show', $shipment) }}"
                                           class="text-xs font-semibold text-slate-600 hover:text-fin-navy">Detail</a>
                                        <a href="{{ route('admin.shipments.edit', $shipment) }}"
                                           class="text-xs font-semibold text-fin-navy hover:text-fin-red">Edit</a>
                                        <form action="{{ route('admin.shipments.destroy', $shipment) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus resi {{ $shipment->tracking_number }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-fin-red hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-10 text-center text-slate-500">No shipments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($shipments->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $shipments->links('vendor.pagination.fin') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
