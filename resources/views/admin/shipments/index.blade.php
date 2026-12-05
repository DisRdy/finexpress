<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Kelola Tracking &amp; Resi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Cari, tambah, perbarui status, dan kelola riwayat perjalanan paket</p>
            </div>
            <a href="{{ route('admin.shipments.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-fin-red text-white text-sm font-semibold hover:bg-fin-red-dark transition-colors shadow-sm">
                <span>+ Tambah Resi</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Search & Filter -->
            <form action="{{ route('admin.shipments.index') }}" method="GET"
                  class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row gap-3">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nomor resi, pengirim, penerima, atau kota tujuan..."
                       class="flex-1 rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">

                <select name="status"
                        class="rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                    <option value="">Semua Status</option>
                    @foreach (['pending' => 'Pending', 'info_received' => 'Info Received', 'in_transit' => 'In Transit', 'out_for_delivery' => 'Out for Delivery', 'air_freight' => 'Air Freight', 'sea_freight' => 'Sea Freight', 'delivered' => 'Delivered', 'failed_attempt' => 'Failed Attempt'] as $val => $label)
                        <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-fin-navy text-white text-sm font-semibold hover:bg-fin-navy-dark transition-colors">
                    Cari
                </button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('admin.shipments.index') }}"
                       class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 text-center">
                        Reset
                    </a>
                @endif
            </form>

            <!-- Table -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-fin-surface text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Nomor Resi</th>
                                <th class="px-6 py-3.5">Layanan</th>
                                <th class="px-6 py-3.5">Pengirim</th>
                                <th class="px-6 py-3.5">Penerima &amp; Tujuan</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($shipments as $shipment)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 font-bold text-fin-navy whitespace-nowrap">
                                        {{ $shipment->tracking_number }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">{{ $shipment->service_type ?: '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600 max-w-[200px] truncate">{{ $shipment->sender_name ?: '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div class="font-medium text-fin-charcoal max-w-[220px] truncate">{{ $shipment->receiver_name ?: '-' }}</div>
                                        <div class="text-xs text-slate-400">{{ $shipment->receiver_city ?: '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-md border text-xs font-bold {{ $shipment->statusBadgeClass() }}">
                                            {{ $shipment->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                                        <a href="{{ route('tracking', ['resi' => $shipment->tracking_number]) }}" target="_blank"
                                           class="text-xs font-semibold text-slate-500 hover:text-fin-navy">Lihat</a>
                                        <a href="{{ route('admin.shipments.edit', $shipment) }}"
                                           class="text-xs font-semibold text-fin-navy hover:text-fin-red">Edit</a>
                                        <form action="{{ route('admin.shipments.destroy', $shipment) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus resi {{ $shipment->tracking_number }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-fin-red hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">Data pengiriman tidak ditemukan.</td>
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
