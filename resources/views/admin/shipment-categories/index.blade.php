<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Shipment Kategori</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola daftar kategori layanan pengiriman FIN Express</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Add Category Form -->
            <form action="{{ route('admin.shipment-categories.store') }}" method="POST"
                  class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                @csrf
                <div class="flex-1 w-full">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                        Nama Kategori <span class="text-fin-red">*</span>
                    </label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           placeholder="Contoh: ANTRE, BEST, LAGAS, WORLDWIDE"
                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                    @error('name') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-fin-red text-white text-sm font-bold hover:bg-fin-red-dark transition-colors shadow-sm shrink-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Kategori</span>
                </button>
            </form>

            <!-- Categories Table -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-fin-surface text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Nama Kategori</th>
                                <th class="px-6 py-3.5">Slug</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.shipment-categories.update', $category) }}" method="POST"
                                              class="flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $category->name }}" required
                                                   class="rounded-lg border-slate-200 bg-fin-surface px-3 py-1.5 text-sm font-bold text-fin-navy focus:border-fin-navy focus:ring-fin-navy">
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-fin-navy text-white text-xs font-semibold hover:bg-fin-navy-dark transition-colors">
                                                Save
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">{{ $category->slug }}</td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <form action="{{ route('admin.shipment-categories.destroy', $category) }}" method="POST" class="inline"
                                              onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('open-confirm-modal', { detail: { form: this, message: 'Yakin ingin menghapus kategori {{ $category->name }}?' } }));">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-fin-red hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-slate-500">Belum ada kategori shipment.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
