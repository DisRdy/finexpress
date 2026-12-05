<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">
                    Dashboard FIN Express
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan operasional pengiriman &amp; tracking resi</p>
            </div>
            <a href="{{ route('admin.shipments.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-fin-red text-white text-sm font-semibold hover:bg-fin-red-dark transition-colors shadow-sm">
                <span>+ Tambah Resi Baru</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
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

            <!-- Recent Shipments -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-fin-navy">Pengiriman Terbaru</h3>
                    <a href="{{ route('admin.shipments.index') }}" class="text-sm font-semibold text-fin-red hover:underline">
                        Kelola Semua Resi &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-fin-surface text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Nomor Resi</th>
                                <th class="px-6 py-3.5">Layanan</th>
                                <th class="px-6 py-3.5">Pengirim &rarr; Tujuan</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($recentShipments as $shipment)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 font-bold text-fin-navy whitespace-nowrap">{{ $shipment->tracking_number }}</td>
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">{{ $shipment->service_type ?: '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div class="font-medium text-fin-charcoal">{{ $shipment->sender_name ?: '-' }}</div>
                                        <div class="text-xs text-slate-400">Tujuan: {{ $shipment->receiver_city ?: '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-md border text-xs font-bold {{ $shipment->statusBadgeClass() }}">
                                            {{ $shipment->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.shipments.edit', $shipment) }}" class="text-fin-navy font-semibold hover:text-fin-red">
                                            Edit / Update
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada data pengiriman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
