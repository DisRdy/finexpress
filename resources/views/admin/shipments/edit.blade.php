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
            @php($trackingUrl = getTrackingUrl($shipment))
            <!-- Update Shipment Form -->
            <form id="edit-shipment-form" action="{{ route('admin.shipments.update', $shipment) }}" method="POST"
                  data-shipment-weight-form
                  class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                @csrf
                @method('PUT')

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <span class="w-1.5 h-6 rounded-full bg-fin-red"></span>
                        <h3 class="text-lg font-extrabold text-fin-navy">Shipment Information</h3>
                    </div>
                    <div class="flex items-center gap-2 min-w-0">
                        <a href="{{ $trackingUrl }}" target="_blank" rel="noopener noreferrer"
                           class="text-xs sm:text-sm font-semibold text-fin-navy hover:text-fin-red underline truncate">
                            {{ $trackingUrl }}
                        </a>
                        <button type="button" data-copy-tracking-btn data-copy-url="{{ $trackingUrl }}"
                            title="Copy link tracking"
                            aria-label="Copy link tracking"
                            class="inline-flex items-center justify-center p-1.5 rounded-lg border border-slate-200 bg-fin-surface text-fin-navy hover:bg-slate-100 transition-colors shrink-0">
                            <svg data-copy-icon class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <svg data-check-icon class="hidden w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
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
                        <label for="weight" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Berat (kg)</label>
                        <input id="weight" name="weight" type="number" step="0.01" min="0" value="{{ old('weight', $shipment->weight) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="quantity" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">QTY</label>
                        <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', $shipment->quantity) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="package_description" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Deskripsi Paket</label>
                        <input id="package_description" name="package_description" type="text" value="{{ old('package_description', $shipment->package_description) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    @include('admin.shipments.partials.dimension-weight-fields', [
                        'shipment' => $shipment,
                        'dimensionColClass' => 'sm:col-span-2',
                        'volumeColClass' => '',
                        'chargeableColClass' => 'sm:col-span-3',
                    ])
                    <div>
                        <label for="type_of_shipment" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Type of Shipment</label>
                        <input id="type_of_shipment" name="type_of_shipment" type="text" value="{{ old('type_of_shipment', $shipment->type_of_shipment) }}" placeholder="Paket / Document" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="pickup_date" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Pickup Date</label>
                        <input id="pickup_date" name="pickup_date" type="date" value="{{ old('pickup_date', $shipment->pickup_date?->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="pickup_time" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Pickup Time</label>
                        <input id="pickup_time" name="pickup_time" type="time" value="{{ old('pickup_time', $shipment->pickup_time) }}" class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-slate-100">
                    <div>
                        <label for="current_status" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Status Saat Ini *</label>
                        <select id="current_status" name="current_status" required class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                            @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                                <option value="{{ $val }}" @selected(old('current_status', $shipment->current_status) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Comments</label>
                        <input id="notes" name="notes" type="text" value="{{ old('notes', $shipment->notes) }}" placeholder="Additional shipment comments..." class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm">
                    </div>
                </div>

                <!-- Generate Foto Resi Button & Preview -->
                <div class="pt-2 space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button"
                                data-generate-receipt-btn
                                data-form-target="#edit-shipment-form"
                                data-receipt-template="offscreen-shipment-receipt"
                                @disabled(blank($shipment->tracking_number))
                                @if (blank($shipment->tracking_number)) title="Simpan shipment dulu untuk membuat nomor resi" @endif
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm {{ blank($shipment->tracking_number) ? 'bg-slate-200 text-slate-500 cursor-not-allowed' : 'bg-fin-navy text-white hover:bg-fin-navy-dark' }}">
                            <svg data-btn-icon class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <svg data-btn-spinner class="hidden w-4 h-4 shrink-0 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span data-btn-label>Generate Resi</span>
                        </button>
                    </div>

                    <div data-receipt-preview-wrapper class="hidden rounded-2xl border border-slate-200 bg-fin-surface p-4 sm:p-6 space-y-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-fin-navy">Preview Foto Resi (A6)</p>
                        <img data-receipt-preview-img src="" alt="Preview Foto Resi"
                             class="w-full max-w-[360px] h-auto rounded-xl border border-slate-200 bg-white shadow-md mx-auto block">

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-2 max-w-[480px] mx-auto">
                            <button type="button" disabled
                                    data-download-receipt-btn
                                    aria-label="Download Resi PNG"
                                    class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-fin-navy text-white text-sm font-bold hover:bg-fin-navy-dark transition-colors shadow-sm opacity-50 cursor-not-allowed">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                <span>Download Resi</span>
                            </button>

                            <button type="button" disabled
                                    data-preview-copy-btn
                                    data-static-tracking-url="{{ $trackingUrl }}"
                                    aria-label="Salin Link Tracking"
                                    class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-fin-navy text-sm font-bold hover:bg-slate-50 transition-colors shadow-sm opacity-50 cursor-not-allowed">
                                <svg data-copy-icon class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                <svg data-check-icon class="hidden w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Copy Link</span>
                            </button>

                            <button type="button" disabled
                                    data-share-receipt-btn
                                    data-static-tracking-url="{{ $trackingUrl }}"
                                    aria-label="Share Resi"
                                    class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-fin-red text-white text-sm font-bold hover:bg-fin-red-dark transition-colors shadow-sm opacity-50 cursor-not-allowed">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                </svg>
                                <span>Share Resi</span>
                            </button>
                        </div>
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

    <!-- Off-screen A6 Receipt Template for html-to-image capture -->
    <div id="offscreen-shipment-receipt" aria-hidden="true"
         style="position: fixed; left: -99999px; top: 0; pointer-events: none;">
        <x-shipment-receipt :shipment="$shipment" />
    </div>
</x-app-layout>
