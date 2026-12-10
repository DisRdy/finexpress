<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Data Shipper</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola data pengirim yang dapat digunakan kembali</p>
            </div>
            <a href="{{ route('admin.shippers.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-fin-red text-white text-sm font-semibold hover:bg-fin-red-dark transition-colors shadow-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add New Shipper</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Search -->
            <form action="{{ route('admin.shippers.index') }}" method="GET"
                  class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row gap-3">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by company name, phone, or email..."
                       class="flex-1 rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">

                <div class="flex gap-2">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-fin-navy text-white text-sm font-semibold hover:bg-fin-navy-dark transition-colors">
                        Search
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('admin.shippers.index') }}"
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
                                <th class="px-6 py-3.5">3 Letter</th>
                                <th class="px-6 py-3.5">Company Name</th>
                                <th class="px-6 py-3.5">Contact Name</th>
                                <th class="px-6 py-3.5">Phone</th>
                                <th class="px-6 py-3.5">Email</th>
                                <th class="px-6 py-3.5">Address</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($shippers as $shipper)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 font-bold text-slate-600 whitespace-nowrap uppercase">{{ $shipper->code ?: '-' }}</td>
                                    <td class="px-6 py-4 font-bold text-fin-navy whitespace-nowrap">{{ $shipper->name }}</td>
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">{{ $shipper->contact_name ?: '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">{{ $shipper->phone }}</td>
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">{{ $shipper->email ?: '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600 max-w-xs truncate">{{ $shipper->address }}</td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                                        <a href="{{ route('admin.shippers.edit', $shipper) }}"
                                           class="text-xs font-semibold text-fin-navy hover:text-fin-red">Edit</a>
                                        <form action="{{ route('admin.shippers.destroy', $shipper) }}" method="POST" class="inline"
                                              onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('open-confirm-modal', { detail: { form: this, message: 'Yakin ingin menghapus shipper {{ $shipper->name }}?' } }));">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-fin-red hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No shippers found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($shippers->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $shippers->links('vendor.pagination.fin') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
