<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Edit Resi: {{ $shipment->tracking_number }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui detail paket &amp; tambahkan riwayat posisi tracking</p>
            </div>
            <a href="{{ route('tracking', ['resi' => $shipment->tracking_number]) }}" target="_blank"
               class="text-sm font-semibold text-fin-navy hover:text-fin-red">Lihat Halaman Publik &rarr;</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Update Shipment Form -->
            <form action="{{ route('admin.shipments.update', $shipment) }}" method="POST"
                  class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="tracking_number" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Nomor Resi *</label>
                        <input id="tracking_number" name="tracking_number" type="text" required value="{{ old('tracking_number', $shipment->tracking_number) }}"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        @error('tracking_number') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="service_type" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Layanan</label>
                        <select id="service_type" name="service_type" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                            <option value="">-- Pilih --</option>
                            @foreach (\App\Models\ShipmentCategory::query()->orderBy('name')->pluck('name') as $svc)
                                <option value="{{ $svc }}" @selected(old('service_type', $shipment->service_type) === $svc)>{{ $svc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="current_status" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Status Saat Ini *</label>
                        <select id="current_status" name="current_status" required class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                            @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                                <option value="{{ $val }}" @selected(old('current_status', $shipment->current_status) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2 border-t border-slate-100">
                    <div class="space-y-4">
                        <h3 class="text-sm font-bold text-fin-navy">Data Pengirim</h3>
                        <input name="sender_name" type="text" value="{{ old('sender_name', $shipment->sender_name) }}" placeholder="Nama Pengirim" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <input name="sender_phone" type="text" value="{{ old('sender_phone', $shipment->sender_phone) }}" placeholder="Telepon Pengirim" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <input name="sender_city" type="text" value="{{ old('sender_city', $shipment->sender_city) }}" placeholder="Kota Asal" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <textarea name="sender_address" rows="2" placeholder="Alamat Pengirim" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">{{ old('sender_address', $shipment->sender_address) }}</textarea>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-sm font-bold text-fin-navy">Data Penerima</h3>
                        <input name="receiver_name" type="text" value="{{ old('receiver_name', $shipment->receiver_name) }}" placeholder="Nama Penerima" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <input name="receiver_phone" type="text" value="{{ old('receiver_phone', $shipment->receiver_phone) }}" placeholder="Telepon Penerima" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <input name="receiver_city" type="text" value="{{ old('receiver_city', $shipment->receiver_city) }}" placeholder="Kota / Negara Tujuan" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                        <textarea name="receiver_address" rows="2" placeholder="Alamat Penerima" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">{{ old('receiver_address', $shipment->receiver_address) }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Berat (kg)</label>
                        <input name="weight" type="number" step="0.01" value="{{ old('weight', $shipment->weight) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Jumlah Koli</label>
                        <input name="pieces" type="number" value="{{ old('pieces', $shipment->pieces) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Deskripsi Paket</label>
                        <input name="package_description" type="text" value="{{ old('package_description', $shipment->package_description) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-fin-navy text-white text-sm font-bold hover:bg-fin-navy-dark transition-colors shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            <!-- Add Tracking History Checkpoint -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                <h3 class="text-lg font-extrabold text-fin-navy">Tambah Riwayat Posisi Paket</h3>

                <form action="{{ route('admin.shipments.histories.store', $shipment) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Status *</label>
                        <select name="status" required class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                            @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Waktu Kejadian *</label>
                        <input name="tracked_at" type="datetime-local" required value="{{ now()->format('Y-m-d\TH:i') }}"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Lokasi / Cabang</label>
                        <input name="location" type="text" placeholder="Contoh: Hub Denpasar / Jakarta"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Keterangan</label>
                        <input name="description" type="text" placeholder="Paket sedang dalam perjalanan..."
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-fin-red text-white text-sm font-bold hover:bg-fin-red-dark transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Tambah Riwayat</span>
                        </button>
                    </div>
                </form>

                <!-- Existing History List (Editable) -->
                <div class="pt-4 border-t border-slate-100 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Riwayat Saat Ini</h4>
                    @forelse ($shipment->histories as $history)
                        <div class="rounded-xl bg-fin-surface p-4 border border-slate-200/70 space-y-3">
                            <form action="{{ route('admin.shipments.histories.update', [$shipment, $history]) }}" method="POST"
                                  class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                                    <select name="status" required class="w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-xs">
                                        @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                                            <option value="{{ $val }}" @selected($history->status === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Waktu</label>
                                    <input name="tracked_at" type="datetime-local" required
                                           value="{{ $history->tracked_at?->format('Y-m-d\TH:i') }}"
                                           class="w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Lokasi</label>
                                    <input name="location" type="text" value="{{ $history->location }}"
                                           class="w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Keterangan</label>
                                    <input name="description" type="text" value="{{ $history->description }}"
                                           class="w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-xs">
                                </div>
                                <div class="sm:col-span-2 lg:col-span-4 flex items-center justify-end gap-3">
                                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-fin-navy text-white text-xs font-semibold hover:bg-fin-navy-dark">
                                        Simpan Riwayat
                                    </button>
                                </div>
                            </form>

                            <form action="{{ route('admin.shipments.histories.destroy', [$shipment, $history]) }}" method="POST"
                                  class="flex justify-end"
                                  onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('open-confirm-modal', { detail: { form: this, message: 'Hapus riwayat ini?' } }));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-fin-red hover:underline">Hapus Riwayat</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada riwayat tracking untuk resi ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
