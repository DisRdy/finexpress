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
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pending / Lainnya</p>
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
            @include('admin.shipments.partials.shipments-table', ['shipments' => $recentShipments])
        </div>
    </div>
    <x-indonesian-date-picker-assets />
</x-app-layout>
