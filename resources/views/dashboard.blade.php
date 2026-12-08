<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-fin-navy leading-tight">
                Dashboard FIN Express
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Ringkasan operasional pengiriman &amp; tracking resi</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Resi</p>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-fin-navy">{{ number_format($totalShipments) }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Dalam Perjalanan</p>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-sky-600">{{ number_format($inTransitCount) }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Terkirim (Delivered)</p>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ number_format($deliveredCount) }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pending / Info</p>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-fin-red">{{ number_format($pendingCount) }}</p>
                </div>
            </div>

            <!-- Search & Filters -->
            <form action="{{ route('dashboard') }}" method="GET"
                  class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex flex-wrap items-center gap-3">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by Nomor Resi (e.g. FN-2000 12345), shipper, receiver..."
                       class="flex-1 min-w-[200px] rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">

                <select name="category"
                        class="rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                    <option value="">All Categories</option>
                    @foreach (\App\Models\ShipmentCategory::query()->orderBy('name')->pluck('name') as $cat)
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

                <input type="text" name="date_from" value="{{ $dateFrom }}" placeholder="dd/mm/yyyy" title="Dari Tanggal"
                       class="js-date-filter w-36 rounded-xl border-slate-200 bg-fin-surface px-3.5 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                <input type="text" name="date_to" value="{{ $dateTo }}" placeholder="dd/mm/yyyy" title="Sampai Tanggal"
                       class="js-date-filter w-36 rounded-xl border-slate-200 bg-fin-surface px-3.5 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">

                <div class="flex gap-2">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-fin-navy text-white text-sm font-semibold hover:bg-fin-navy-dark transition-colors">
                        Filter
                    </button>
                    @if ($search !== '' || $status !== '' || $category !== '' || $dateFrom !== '' || $dateTo !== '')
                        <a href="{{ route('dashboard') }}"
                           class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Shipments Table (Same as Riwayat Tracking) -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full divide-y divide-slate-200 text-xs">
                        <thead class="bg-fin-surface text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-3 py-3">Nomor Resi</th>
                                <th class="px-3 py-3">Tanggal</th>
                                <th class="px-3 py-3">Shipper</th>
                                <th class="px-3 py-3">Receiver</th>
                                <th class="px-3 py-3">Origin</th>
                                <th class="px-3 py-3">Destination</th>
                                <th class="px-3 py-3">Courier</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="px-3 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($recentShipments as $shipment)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-3 py-3 font-bold text-fin-navy whitespace-nowrap">
                                        <a href="{{ route('admin.shipments.show', $shipment) }}" class="hover:text-fin-red">
                                            {{ $shipment->tracking_number }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-3 text-slate-600 whitespace-nowrap">{{ $shipment->created_at?->format('d/m/Y') ?: '-' }}</td>
                                    <td class="px-3 py-3 text-slate-600 max-w-[110px] truncate">{{ $shipment->sender_name ?: '-' }}</td>
                                    <td class="px-3 py-3 text-slate-600 max-w-[110px] truncate">{{ $shipment->receiver_name ?: '-' }}</td>
                                    <td class="px-3 py-3 text-slate-600 max-w-[90px] truncate">{{ $shipment->sender_city ?: '-' }}</td>
                                    <td class="px-3 py-3 text-slate-600 max-w-[90px] truncate">{{ $shipment->receiver_city ?: '-' }}</td>
                                    <td class="px-3 py-3 text-slate-600 max-w-[90px] truncate">{{ $shipment->courier_name ?: '-' }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-md border text-[11px] font-bold {{ $shipment->statusBadgeClass() }}">
                                            {{ $shipment->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-right whitespace-nowrap space-x-2">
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
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-slate-500">No shipments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($recentShipments->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $recentShipments->links('vendor.pagination.fin') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            flatpickr('.js-date-filter', {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: true,
            });
        });
    </script>
</x-app-layout>
