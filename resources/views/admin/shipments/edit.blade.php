<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Edit Resi: {{ $shipment->tracking_number }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui detail pengiriman, informasi pengirim, penerima, dan riwayat perjalanan</p>
            </div>
            <a href="{{ route('tracking', ['resi' => $shipment->tracking_number]) }}" target="_blank"
               class="text-sm font-semibold text-fin-navy hover:text-fin-red">Lihat Halaman Publik &rarr;</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6"
             x-data="{
                 activeTab: 'shipper',
                 savedHistoryCount: {{ $shipment->histories->count() }},
                 historySeed: 0,
                 histories: @js(array_values(old('histories', []))).map((item, idx) => ({ _key: 'old-' + idx, ...item, address: item.location ?? item.address ?? '' })),
                 addHistory() {
                     this.histories.unshift({ _key: 'new-' + (++this.historySeed), time: '', date: '', status: 'accepted', remarks: '', address: '', link_map: '' });
                 },
                 removeHistory(index) {
                     this.histories.splice(index, 1);
                 }
             }">
            @php
                $trackingUrl = \App\Models\Shipment::getTrackingUrl($shipment);
                $typeVal = (string) old('type_of_shipment', $shipment->type_of_shipment ?? '');
                $isPresetType = in_array($typeVal, ['Package', 'Document', ''], true);
            @endphp

            <form id="edit-shipment-form" action="{{ route('admin.shipments.update', $shipment) }}" method="POST"
                  data-shipment-weight-form
                  class="space-y-6">
                @csrf
                @method('PUT')

                <!-- 1. Shipment Information (Main Header) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-1.5 h-6 rounded-full bg-fin-red"></span>
                        <h3 class="text-lg font-extrabold text-fin-navy">Shipment Information</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="tracking_number"
                                   class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">
                                Nomor Resi *
                            </label>
                            <input id="tracking_number" name="tracking_number" type="text" required
                                   value="{{ old('tracking_number', $shipment->tracking_number) }}"
                                   placeholder="e.g. FN-2000 123456"
                                   class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm font-semibold text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                            @error('tracking_number')
                                <p class="mt-1.5 text-xs font-semibold text-fin-red">{{ $message }}</p>
                            @enderror
                            @error('tracking_key')
                                <p class="mt-1.5 text-xs font-semibold text-fin-red">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="service_type"
                                   class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">
                                Service
                            </label>
                            <select id="service_type" name="service_type"
                                    class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm font-semibold text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                <option value="">-- Select Service --</option>
                                @foreach (\App\Models\ShipmentCategory::query()->orderBy('name')->pluck('name') as $category)
                                    <option value="{{ $category }}" @selected(old('service_type', $shipment->service_type) === $category)>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_type')
                                <p class="mt-1.5 text-xs text-fin-red">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="shipment_category"
                                   class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">
                                Shipment Categories
                            </label>
                            <select id="shipment_category" name="shipment_category"
                                    class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm font-semibold text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                <option value="">-- Select Category --</option>
                                @foreach (\App\Models\TrackingCategory::query()->orderBy('name')->pluck('name') as $trackingCat)
                                    <option value="{{ $trackingCat }}" @selected(old('shipment_category', $shipment->shipment_category) === $trackingCat)>
                                        {{ $trackingCat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('shipment_category')
                                <p class="mt-1.5 text-xs text-fin-red">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-5 pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <span class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Link Tracking</span>
                            <div class="flex items-center gap-2">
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
                    </div>
                </div>

                <!-- Interactive Tabs: Shipper, Receiver, Shipment -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <!-- Tab Navigation -->
                    <div class="border-b border-slate-200 bg-fin-surface/70 px-4 sm:px-6 pt-4 flex flex-wrap gap-2">
                        <button type="button" @click="activeTab = 'shipper'" :class="activeTab === 'shipper'
                                    ? 'bg-white text-fin-red border-t-2 border-t-fin-red border-x border-slate-200 -mb-px'
                                    : 'text-slate-600 hover:text-fin-navy'"
                                class="px-4 sm:px-5 py-3 rounded-t-xl text-xs sm:text-sm font-bold transition-colors">
                            Shipper Information
                        </button>
                        <button type="button" @click="activeTab = 'receiver'" :class="activeTab === 'receiver'
                                    ? 'bg-white text-fin-red border-t-2 border-t-fin-red border-x border-slate-200 -mb-px'
                                    : 'text-slate-600 hover:text-fin-navy'"
                                class="px-4 sm:px-5 py-3 rounded-t-xl text-xs sm:text-sm font-bold transition-colors">
                            Receiver Information
                        </button>
                        <button type="button" @click="activeTab = 'shipment'" :class="activeTab === 'shipment'
                                    ? 'bg-white text-fin-red border-t-2 border-t-fin-red border-x border-slate-200 -mb-px'
                                    : 'text-slate-600 hover:text-fin-navy'"
                                class="px-4 sm:px-5 py-3 rounded-t-xl text-xs sm:text-sm font-bold transition-colors">
                            Shipment Information
                        </button>
                    </div>

                    <div class="p-6 sm:p-8">
                        <!-- 2. Shipper Information Tab -->
                        @include('admin.shipments.partials.shipper-tab', ['shipment' => $shipment])

                        <!-- 3. Receiver Information Tab -->
                        @include('admin.shipments.partials.receiver-tab', ['shipment' => $shipment])

                        <!-- 4. Shipment Information Tab -->
                        <div x-show="activeTab === 'shipment'" x-transition.opacity x-cloak class="space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="courier_name"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Courier</label>
                                    <select id="courier_name" name="courier_name"
                                            class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                        <option value="">-- Select Courier --</option>
                                        @foreach (\App\Models\Courier::query()->orderBy('name')->pluck('name') as $courier)
                                            <option value="{{ $courier }}" @selected(old('courier_name', $shipment->courier_name) === $courier)>
                                                {{ $courier }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div x-data="{
                                    selectedType: @js($isPresetType ? $typeVal : 'Other'),
                                    customType: @js($isPresetType ? '' : $typeVal)
                                }">
                                    <label for="type_of_shipment_select"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Type
                                        of Shipment</label>
                                    <select id="type_of_shipment_select" x-model="selectedType"
                                            :name="selectedType === 'Other' ? '' : 'type_of_shipment'"
                                            class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                        <option value="">-- Select Type --</option>
                                        <option value="Package">Package</option>
                                        <option value="Document">Document</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <input x-show="selectedType === 'Other'" x-cloak type="text" x-model="customType"
                                           :name="selectedType === 'Other' ? 'type_of_shipment' : ''"
                                           placeholder="Enter type of shipment"
                                           class="mt-2 w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>

                                <div>
                                    <label for="pickup_date"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Pickup
                                        Date</label>
                                    <input id="pickup_date" name="pickup_date" type="text" placeholder="dd/mm/yyyy"
                                           value="{{ old('pickup_date', $shipment->pickup_date?->format('Y-m-d')) }}"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>

                                <div>
                                    <label for="pickup_time"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Pickup
                                        Time</label>
                                    <input id="pickup_time" name="pickup_time" type="text" placeholder="HH:MM" maxlength="5"
                                           value="{{ \App\Models\Shipment::normalize24HourTime(old('pickup_time', $shipment->pickup_time)) }}"
                                           class="js-time-24hr w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>

                                <div>
                                    <label for="freight_mode"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Mode</label>
                                    <select id="freight_mode" name="freight_mode"
                                            class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                        <option value="">-- Select Mode --</option>
                                        @foreach (['Air Freight', 'Sea Freight', 'Land', 'City Courier'] as $mode)
                                            <option value="{{ $mode }}" @selected(old('freight_mode', $shipment->freight_mode) === $mode)>{{ $mode }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="package_description"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Product</label>
                                    <input id="package_description" name="package_description" type="text"
                                           value="{{ old('package_description', $shipment->package_description) }}" placeholder="Document / Parcel"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>

                                <div x-data="{ origin: @js(old('sender_city', $shipment->sender_city ?? '')) }">
                                    <label for="sender_city"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Origin</label>
                                    <input id="sender_city" name="sender_city" type="text"
                                           x-model="origin" list="origin_suggestions" placeholder="Origin city"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    <datalist id="origin_suggestions">
                                        <option value="Denpasar">
                                    </datalist>
                                    <div class="mt-1.5 flex items-center gap-2">
                                        <span class="text-[11px] text-slate-400">Rekomendasi:</span>
                                        <button type="button" @click="origin = 'Denpasar'"
                                                class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-fin-surface border border-slate-200 text-fin-navy hover:bg-fin-navy hover:text-white transition">
                                            Denpasar
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label for="receiver_city"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Destination</label>
                                    <input id="receiver_city" name="receiver_city" type="text"
                                           value="{{ old('receiver_city', $shipment->receiver_city) }}" placeholder="Destination city / country"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>

                                <div>
                                    <label for="quantity"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">QTY</label>
                                    <input id="quantity" name="quantity" type="number" min="1"
                                           value="{{ old('quantity', $shipment->quantity) }}" placeholder="1"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>

                                <div>
                                    <label for="weight"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Weight</label>
                                    <input id="weight" name="weight" type="number" step="0.01" min="0"
                                           value="{{ old('weight', $shipment->weight) }}" placeholder="e.g. 1.50"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>

                                @include('admin.shipments.partials.dimension-weight-fields', [
                                    'shipment' => $shipment,
                                    'dimensionColClass' => '',
                                    'volumeColClass' => '',
                                    'chargeableColClass' => 'md:col-span-2',
                                ])

                                <div>
                                    <label for="carrier_name"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Vendor</label>
                                    <select id="carrier_name" name="carrier_name"
                                            class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                        <option value="">-- Select Vendor --</option>
                                        @foreach (\App\Models\Vendor::query()->orderBy('name')->pluck('name') as $vendor)
                                            <option value="{{ $vendor }}" @selected(old('carrier_name', $shipment->carrier_name) === $vendor)>
                                                {{ $vendor }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="carrier_reference_number"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Vendor
                                        Reference Number</label>
                                    <input id="carrier_reference_number" name="carrier_reference_number" type="text"
                                           value="{{ old('carrier_reference_number', $shipment->carrier_reference_number) }}"
                                           placeholder="Vendor tracking / reference number"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>

                                <div class="md:col-span-2">
                                    <label for="notes"
                                           class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Remarks</label>
                                    <input id="notes" name="notes" type="text" value="{{ old('notes', $shipment->notes) }}"
                                           placeholder="Additional shipment remarks..."
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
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

                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2.5 pt-2 max-w-[660px] mx-auto">
                                        <button type="button" disabled
                                                data-download-receipt-btn
                                                aria-label="Download Resi PNG"
                                                class="min-h-[44px] inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-fin-navy text-white text-sm font-bold whitespace-nowrap hover:bg-fin-navy-dark transition-colors shadow-sm opacity-50 cursor-not-allowed">
                                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            <span>Download Resi</span>
                                        </button>

                                        <button type="button" disabled
                                                data-preview-copy-btn
                                                data-static-tracking-url="{{ $trackingUrl }}"
                                                aria-label="Salin Link Tracking"
                                                class="min-h-[44px] inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-fin-navy text-sm font-bold whitespace-nowrap hover:bg-slate-50 transition-colors shadow-sm opacity-50 cursor-not-allowed">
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
                                                aria-label="Copy Share Resi"
                                                class="min-h-[44px] inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-fin-red text-white text-sm font-bold whitespace-nowrap hover:bg-fin-red-dark transition-colors shadow-sm opacity-50 cursor-not-allowed">
                                            <svg data-copy-icon class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                            <svg data-check-icon class="hidden w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>Copy Share</span>
                                        </button>

                                        <button type="button" disabled
                                                data-hide-receipt-btn
                                                aria-label="Sembunyikan Preview Resi"
                                                class="min-h-[44px] inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-bold whitespace-nowrap hover:bg-slate-100 hover:text-fin-charcoal transition-colors shadow-sm opacity-50 cursor-not-allowed">
                                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                            </svg>
                                            <span>Hide Resi</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="show_shipment_info" value="1">
                        </div>
                    </div>
                </div>

                <!-- 5. Shipment History (Only visible on Shipment Information tab) -->
                <div x-show="activeTab === 'shipment'" x-cloak
                     class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-1.5 h-6 rounded-full bg-fin-navy"></span>
                            <h3 class="text-lg font-extrabold text-fin-navy">Shipment History</h3>
                        </div>
                        <button type="button" @click="addHistory()"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-fin-navy text-white text-xs font-bold hover:bg-fin-navy-dark transition-colors">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Add More</span>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(item, index) in histories" :key="item._key">
                            <div class="rounded-xl border border-slate-200 bg-fin-surface p-4 sm:p-5 space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-fin-navy"
                                          x-text="'New History #' + (savedHistoryCount + histories.length - index)"></span>
                                    <button type="button" @click="removeHistory(index)"
                                            class="text-xs font-bold text-fin-red hover:underline">
                                        Remove
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Time</label>
                                        <input type="text" :name="`histories[${index}][time]`" x-model="item.time"
                                               placeholder="HH:MM" maxlength="5"
                                               x-init="$nextTick(() => window.initIndonesianTimePicker && window.initIndonesianTimePicker($el, (timeStr) => { item.time = timeStr }))"
                                               class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Date</label>
                                        <input type="text" :name="`histories[${index}][date]`"
                                               x-model="item.date"
                                               placeholder="dd/mm/yyyy"
                                               data-indo-date-dynamic
                                               x-init="$nextTick(() => window.initIndonesianDatePicker && window.initIndonesianDatePicker($el, (dateStr) => { item.date = dateStr }))"
                                               class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Status</label>
                                        <select :name="`histories[${index}][status]`" x-model="item.status"
                                                class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                            @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                                                <option value="{{ $val }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Remarks</label>
                                        <input type="text" :name="`histories[${index}][remarks]`" x-model="item.remarks"
                                               list="history_remarks_suggestions" data-history-suggest="remarks"
                                               placeholder="Status remarks"
                                               class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1"><span class="sr-only">Hub Location</span><span aria-hidden="true" class="after:content-['Address']"></span></label>
                                        <input type="text" :name="`histories[${index}][location]`" x-model="item.address"
                                               list="history_location_suggestions" data-history-suggest="location"
                                               placeholder="Location / Hub"
                                               class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                </div>
                            </div>
                        </template>

                        @foreach ($shipment->histories as $history)
                            <div class="rounded-xl border border-slate-200 bg-fin-surface p-4 sm:p-5 space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-fin-navy">
                                        Saved History #{{ $shipment->histories->count() - $loop->index }}
                                    </span>
                                    <button type="button"
                                            @click="window.dispatchEvent(new CustomEvent('open-confirm-modal', { detail: { form: document.getElementById('delete-history-{{ $history->id }}'), message: 'Hapus riwayat ini?' } }))"
                                            class="text-xs font-bold text-fin-red hover:underline">
                                        Remove
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Time</label>
                                        <input type="text"
                                               name="existing_histories[{{ $history->id }}][time]"
                                               value="{{ \App\Models\Shipment::normalize24HourTime(old("existing_histories.{$history->id}.time", $history->tracked_at?->format('H:i'))) }}"
                                               placeholder="HH:MM" maxlength="5"
                                               class="js-time-24hr w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Date</label>
                                        <input type="text"
                                               name="existing_histories[{{ $history->id }}][date]"
                                               value="{{ old("existing_histories.{$history->id}.date", $history->tracked_at?->format('Y-m-d')) }}"
                                               placeholder="dd/mm/yyyy"
                                               class="js-date-indo w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Status</label>
                                        <select name="existing_histories[{{ $history->id }}][status]"
                                                class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                            @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                                                <option value="{{ $val }}" @selected(old("existing_histories.{$history->id}.status", $history->status) === $val)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Remarks</label>
                                        <input type="text"
                                               name="existing_histories[{{ $history->id }}][remarks]"
                                               value="{{ old("existing_histories.{$history->id}.remarks", $history->description) }}"
                                               list="history_remarks_suggestions" data-history-suggest="remarks"
                                               placeholder="Status remarks"
                                               class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1"><span class="sr-only">Hub Location</span><span aria-hidden="true" class="after:content-['Address']"></span></label>
                                        <input type="text"
                                               name="existing_histories[{{ $history->id }}][location]"
                                               value="{{ old("existing_histories.{$history->id}.location", old("existing_histories.{$history->id}.address", $history->location)) }}"
                                               list="history_location_suggestions" data-history-suggest="location"
                                               placeholder="Location / Hub"
                                               class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if ($shipment->histories->isEmpty())
                            <p x-show="histories.length === 0" class="text-sm text-slate-500">
                                Belum ada riwayat tracking. Klik <strong>Add More</strong> untuk menambah riwayat.
                            </p>
                        @endif
                    </div>
                    <datalist id="history_remarks_suggestions"></datalist>
                    <datalist id="history_location_suggestions"></datalist>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit"
                            class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-fin-red text-white text-sm font-bold uppercase tracking-wider hover:bg-fin-red-dark transition-colors shadow-md shadow-fin-red/20">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            @foreach ($shipment->histories as $history)
                <form id="delete-history-{{ $history->id }}"
                      action="{{ route('admin.shipments.histories.destroy', [$shipment, $history]) }}"
                      method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>

    <!-- Off-screen A6 Receipt Template for html-to-image capture -->
    <div id="offscreen-shipment-receipt" aria-hidden="true"
         style="position: fixed; left: -99999px; top: 0; pointer-events: none;">
        <x-shipment-receipt :shipment="$shipment" />
    </div>

    <x-indonesian-date-picker-assets />
</x-app-layout>
