<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Tambah Resi Baru</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('admin.shipments.store') }}" method="POST"
                  class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="tracking_number" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Nomor Resi *</label>
                        <input id="tracking_number" name="tracking_number" type="text" required value="{{ old('tracking_number') }}"
                               placeholder="FN-2000 099001"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        @error('tracking_number') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="service_type" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Layanan</label>
                        <select id="service_type" name="service_type" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                            <option value="">-- Pilih --</option>
                            @foreach (['ANTRE', 'BEST', 'LAGAS', 'Domestic', 'International', 'Freight'] as $svc)
                                <option value="{{ $svc }}" @selected(old('service_type') === $svc)>{{ $svc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="current_status" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Status *</label>
                        <select id="current_status" name="current_status" required class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                            @foreach (['pending' => 'Pending', 'info_received' => 'Info Received', 'in_transit' => 'In Transit', 'out_for_delivery' => 'Out for Delivery', 'air_freight' => 'Air Freight', 'sea_freight' => 'Sea Freight', 'delivered' => 'Delivered', 'failed_attempt' => 'Failed Attempt'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('current_status', 'info_received') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2 border-t border-slate-100">
                    <div class="space-y-4">
                        <h3 class="text-sm font-bold text-fin-navy">Data Pengirim</h3>
                        <input name="sender_name" type="text" value="{{ old('sender_name') }}" placeholder="Nama Pengirim" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <input name="sender_phone" type="text" value="{{ old('sender_phone') }}" placeholder="Telepon Pengirim" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <input name="sender_city" type="text" value="{{ old('sender_city', 'Denpasar') }}" placeholder="Kota Asal" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <textarea name="sender_address" rows="2" placeholder="Alamat Pengirim" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">{{ old('sender_address') }}</textarea>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-sm font-bold text-fin-navy">Data Penerima</h3>
                        <input name="receiver_name" type="text" value="{{ old('receiver_name') }}" placeholder="Nama Penerima" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <input name="receiver_phone" type="text" value="{{ old('receiver_phone') }}" placeholder="Telepon Penerima" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <input name="receiver_city" type="text" value="{{ old('receiver_city') }}" placeholder="Kota / Negara Tujuan" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <textarea name="receiver_address" rows="2" placeholder="Alamat Penerima" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">{{ old('receiver_address') }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Berat (kg)</label>
                        <input name="weight" type="number" step="0.01" value="{{ old('weight') }}" placeholder="1.00" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Jumlah Koli</label>
                        <input name="pieces" type="number" value="{{ old('pieces', 1) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Deskripsi Paket</label>
                        <input name="package_description" type="text" value="{{ old('package_description') }}" placeholder="Document / Paket" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-fin-red text-white text-sm font-bold hover:bg-fin-red-dark transition-colors shadow-sm">
                        Simpan Resi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
