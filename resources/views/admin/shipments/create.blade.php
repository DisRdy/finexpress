<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Add New Shipment</h2>
                <p class="text-xs text-slate-500 mt-0.5">Buat data pengiriman baru lengkap dengan detail pengirim,
                    penerima, dan riwayat perjalanan</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <form id="create-shipment-form" action="{{ route('admin.shipments.store') }}" method="POST"
                  data-shipment-weight-form
                  x-data="{
                      activeTab: 'shipper',
                      histories: [],
                      addHistory() {
                          this.histories.push({ time: '', date: '', status: 'accepted', remarks: '', address: '', link_map: '' });
                      },
                      removeHistory(index) {
                          this.histories.splice(index, 1);
                      }
                  }" class="space-y-6">
                @csrf

                <!-- 1. Shipment Information (Main Header) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-1.5 h-6 rounded-full bg-fin-red"></span>
                        <h3 class="text-lg font-extrabold text-fin-navy">Shipment Information</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            @if ($isAutoTrackingEnabled ?? false)
                                <label for="tracking_number"
                                    class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">
                                    Nomor Resi (Auto)
                                </label>
                                <input id="tracking_number" type="text" readonly aria-readonly="true"
                                    value="{{ $previewTrackingNumber ?? '' }}"
                                    placeholder="Batas nomor resi tahun ini tercapai"
                                    class="w-full rounded-xl border-slate-200 bg-slate-100 px-4 py-3 text-sm font-extrabold tracking-wide text-fin-navy cursor-not-allowed focus:border-slate-200 focus:ring-0">
                                <p class="mt-1.5 text-[11px] text-slate-500">
                                    Preview nomor resi berikutnya. Nomor resmi dialokasikan otomatis oleh sistem saat disimpan.
                                </p>
                                @if (! empty($trackingLimitError))
                                    <p class="mt-1.5 text-xs font-semibold text-fin-red">{{ $trackingLimitError }}</p>
                                @endif
                            @else
                                <label for="tracking_number"
                                    class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">
                                    Nomor Resi *
                                </label>
                                <input id="tracking_number" name="tracking_number" type="text" required
                                    value="{{ old('tracking_number') }}"
                                    placeholder="e.g. FN-2000 123456"
                                    class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm font-semibold text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                <p class="mt-1.5 text-[11px] text-slate-500">
                                    Input manual nomor resi. Penomoran otomatis aktif mulai tahun {{ $autoTrackingStartYear ?? 2027 }}.
                                </p>
                            @endif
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
                                    <option value="{{ $category }}" @selected(old('service_type') === $category)>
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
                                    <option value="{{ $trackingCat }}" @selected(old('shipment_category') === $trackingCat)>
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
                                <span class="text-sm text-slate-400 italic truncate">Link tracking akan tersedia setelah shipment disimpan.</span>
                                <button type="button" disabled data-copy-tracking-btn
                                    title="Simpan shipment dulu untuk menyalin link tracking"
                                    aria-label="Copy link tracking"
                                    class="inline-flex items-center justify-center p-1.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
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
                        @include('admin.shipments.partials.shipper-tab')

                        <!-- 3. Receiver Information Tab -->
                        @include('admin.shipments.partials.receiver-tab')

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
                                            <option value="{{ $courier }}" @selected(old('courier_name') === $courier)>
                                                {{ $courier }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div x-data="{
                                    selectedType: '{{ in_array(old('type_of_shipment'), ['Paket', 'Document', '']) ? old('type_of_shipment') : 'Other' }}',
                                    customType: '{{ in_array(old('type_of_shipment'), ['Paket', 'Document', '']) ? '' : old('type_of_shipment') }}'
                                }">
                                    <label for="type_of_shipment_select"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Type
                                        of Shipment</label>
                                    <select id="type_of_shipment_select" x-model="selectedType"
                                        :name="selectedType === 'Other' ? '' : 'type_of_shipment'"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                        <option value="">-- Select Type --</option>
                                        <option value="Paket">Paket</option>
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
                                        value="{{ old('pickup_date') }}"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="pickup_time"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Pickup
                                        Time</label>
                                    <input id="pickup_time" name="pickup_time" type="time"
                                        value="{{ old('pickup_time') }}"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="freight_mode"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Mode</label>
                                    <select id="freight_mode" name="freight_mode"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                        <option value="">-- Select Mode --</option>
                                        @foreach (['Air Freight', 'Sea Freight', 'Land', 'City Courier'] as $mode)
                                            <option value="{{ $mode }}" @selected(old('freight_mode') === $mode)>{{ $mode }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="package_description"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Product</label>
                                    <input id="package_description" name="package_description" type="text"
                                        value="{{ old('package_description') }}" placeholder="Document / Parcel"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div x-data="{ origin: @js(old('sender_city', '')) }">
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
                                        value="{{ old('receiver_city') }}" placeholder="Destination city / country"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="quantity"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">QTY</label>
                                    <input id="quantity" name="quantity" type="number" value="{{ old('quantity', 1) }}"
                                        placeholder="1"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="weight"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Weight</label>
                                    <input id="weight" name="weight" type="number" step="0.01" min="0"
                                        value="{{ old('weight') }}" placeholder="e.g. 1.50"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                @include('admin.shipments.partials.dimension-weight-fields', [
                                    'shipment' => null,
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
                                            <option value="{{ $vendor }}" @selected(old('carrier_name') === $vendor)>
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
                                        value="{{ old('carrier_reference_number') }}"
                                        placeholder="Vendor tracking / reference number"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="current_status"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Status</label>
                                    <select id="current_status" name="current_status"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                        @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                                            <option value="{{ $val }}" @selected(old('current_status', 'accepted') === $val)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="notes"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Comments</label>
                                    <input id="notes" name="notes" type="text" value="{{ old('notes') }}"
                                        placeholder="Additional shipment comments..."
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                            </div>

                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                <button type="button" disabled
                                    title="Simpan shipment dulu untuk membuat nomor resi"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-200 text-slate-500 text-sm font-bold cursor-not-allowed">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Generate Resi</span>
                                </button>
                                <span class="text-xs text-slate-400">Simpan shipment dulu untuk membuat nomor resi resmi dan generate foto resi.</span>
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
                        <template x-for="(item, index) in histories" :key="index">
                            <div class="rounded-xl border border-slate-200 bg-fin-surface p-4 sm:p-5 space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-fin-navy"
                                        x-text="'History #' + (index + 1)"></span>
                                    <button type="button" @click="removeHistory(index)"
                                        class="text-xs font-bold text-fin-red hover:underline">
                                        Remove
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Time</label>
                                        <input type="time" :name="`histories[${index}][time]`" x-model="item.time"
                                            class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Date</label>
                                        <input type="date" lang="id-ID" :name="`histories[${index}][date]`"
                                            x-model="item.date"
                                            class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Status</label>
                                        <select :name="`histories[${index}][status]`" x-model="item.status"
                                            class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                            @foreach (\App\Models\Shipment::STATUSES as $val => $label)
                                                <option value="{{ $val }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Remarks</label>
                                        <input type="text" :name="`histories[${index}][remarks]`" x-model="item.remarks"
                                            placeholder="Status remarks"
                                            class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1">Address</label>
                                        <input type="text" :name="`histories[${index}][address]`" x-model="item.address"
                                            placeholder="Location / Hub address"
                                            class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-fin-red text-white text-sm font-bold uppercase tracking-wider hover:bg-fin-red-dark transition-colors shadow-md shadow-fin-red/20">
                        Save Shipment
                    </button>
                </div>
            </form>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            flatpickr('#pickup_date', {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: true,
            });
        });
    </script>
</x-app-layout>