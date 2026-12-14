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
                        <div x-show="activeTab === 'shipper'" x-transition.opacity class="space-y-5" x-data="{
                                 shipperOpen: false,
                                 shipperQuery: '',
                                 shipperResults: [],
                                 shipperLoading: false,
                                 selectedShipper: null,
                                 senderCode: @js(old('sender_code', '')),
                                 senderName: @js(old('sender_name', '')),
                                 senderContactName: @js(old('sender_contact_name', '')),
                                 senderPhone: @js(old('sender_phone', '')),
                                 senderEmail: @js(old('sender_email', '')),
                                 senderAddress: @js(old('sender_address', '')),
                                 searchTimeout: null,
                                 fetchShippers() {
                                     this.shipperLoading = true;
                                     fetch(`{{ route('admin.shippers.search') }}?q=${encodeURIComponent(this.shipperQuery)}`)
                                         .then(res => res.json())
                                         .then(data => {
                                             this.shipperResults = data;
                                             this.shipperLoading = false;
                                         })
                                         .catch(() => {
                                             this.shipperResults = [];
                                             this.shipperLoading = false;
                                         });
                                 },
                                 openDropdown() {
                                     this.shipperOpen = !this.shipperOpen;
                                     if (this.shipperOpen && this.shipperResults.length === 0) {
                                         this.fetchShippers();
                                     }
                                 },
                                 onSearchInput() {
                                     clearTimeout(this.searchTimeout);
                                     this.searchTimeout = setTimeout(() => this.fetchShippers(), 250);
                                 },
                                 selectShipper(shipper) {
                                     this.selectedShipper = shipper;
                                     this.senderCode = shipper.code || '';
                                     this.senderName = shipper.name || '';
                                     this.senderContactName = shipper.contact_name || '';
                                     this.senderPhone = shipper.phone || '';
                                     this.senderEmail = shipper.email || '';
                                     this.senderAddress = shipper.address || '';
                                     this.shipperOpen = false;
                                 },
                                 clearShipper() {
                                     this.selectedShipper = null;
                                     this.senderCode = '';
                                     this.senderName = '';
                                     this.senderContactName = '';
                                     this.senderPhone = '';
                                     this.senderEmail = '';
                                     this.senderAddress = '';
                                     this.shipperQuery = '';
                                 }
                             }" @keydown.escape.window="shipperOpen = false">

                            <!-- Select Saved Shipper Dropdown -->
                            <div class="relative pb-4 border-b border-slate-100">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-fin-navy">
                                        Select Saved Shipper
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <span x-show="selectedShipper" x-cloak
                                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span x-text="'Selected: ' + (selectedShipper?.name || '')"></span>
                                        </span>
                                        <button type="button" x-show="selectedShipper" x-cloak @click="clearShipper()"
                                            class="text-xs font-bold text-fin-red hover:underline">
                                            Clear Selection
                                        </button>
                                    </div>
                                </div>

                                <div class="relative" @click.outside="shipperOpen = false">
                                    <button type="button" @click="openDropdown()"
                                        class="w-full flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-fin-surface px-4 py-3 text-sm text-left hover:border-fin-navy/40 focus:outline-none focus:ring-2 focus:ring-fin-navy/20 transition-colors">
                                        <span class="flex items-center gap-2.5 text-slate-500 truncate">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                            <span
                                                x-text="selectedShipper ? (selectedShipper.name + ' (' + selectedShipper.phone + ')') : 'Search shipper name, phone, or email...'"
                                                :class="selectedShipper ? 'text-fin-charcoal font-semibold' : 'text-slate-400'"></span>
                                        </span>
                                        <svg :class="shipperOpen ? 'rotate-180' : ''"
                                            class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <!-- Dropdown Panel -->
                                    <div x-show="shipperOpen" x-cloak x-transition.opacity
                                        class="absolute z-30 mt-2 w-full rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
                                        <div class="p-2.5 border-b border-slate-100 bg-fin-surface/60">
                                            <div class="relative">
                                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                                <input type="text" x-model="shipperQuery" @input="onSearchInput()"
                                                    placeholder="Search shipper name, phone, or email..."
                                                    class="w-full rounded-lg border-slate-200 bg-white pl-9 pr-3 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                            </div>
                                        </div>

                                        <div class="max-h-60 overflow-y-auto divide-y divide-slate-100">
                                            <div x-show="shipperLoading"
                                                class="px-4 py-4 text-center text-xs text-slate-500">
                                                Searching shippers...
                                            </div>

                                            <template x-if="!shipperLoading && shipperResults.length === 0">
                                                <div class="px-4 py-4 text-center text-xs text-slate-500"
                                                    x-text="shipperQuery.trim() !== '' ? 'No shipper found' : 'No saved shippers yet'">
                                                </div>
                                            </template>

                                            <template x-for="shipper in shipperResults" :key="shipper.id">
                                                <button type="button" @click="selectShipper(shipper)"
                                                    class="w-full text-left px-4 py-3 hover:bg-fin-surface transition-colors flex items-center justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-bold text-fin-navy truncate"
                                                            x-text="shipper.name"></p>
                                                        <p class="text-xs text-slate-500 truncate"
                                                            x-text="shipper.phone + (shipper.email ? ' • ' + shipper.email : '')">
                                                        </p>
                                                    </div>
                                                    <span
                                                        class="text-xs font-semibold text-fin-red shrink-0">Select</span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                    <div class="sm:col-span-1">
                                        <label for="sender_code"
                                            class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">3 Letter</label>
                                        <input id="sender_code" name="sender_code" type="text" maxlength="10" x-model="senderCode"
                                            placeholder="FIN"
                                            class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm uppercase text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label for="sender_name"
                                            class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Company
                                            Name</label>
                                        <input id="sender_name" name="sender_name" type="text" x-model="senderName"
                                            placeholder="Enter company name"
                                            class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    </div>
                                </div>
                                <div>
                                    <label for="sender_contact_name"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Contact
                                        Name</label>
                                    <input id="sender_contact_name" name="sender_contact_name" type="text"
                                        x-model="senderContactName" placeholder="Enter contact name"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="sender_phone"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Phone</label>
                                    <input id="sender_phone" name="sender_phone" type="text" x-model="senderPhone"
                                        placeholder="Enter phone number"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="sender_email"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Email</label>
                                    <input id="sender_email" name="sender_email" type="email" x-model="senderEmail"
                                        placeholder="shipper@email.com"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="sender_address"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Address</label>
                                    <textarea id="sender_address" name="sender_address" rows="2" x-model="senderAddress"
                                        placeholder="Enter shipper address"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy"></textarea>
                                </div>
                            </div>

                            <input type="hidden" name="show_shipper_info" value="1">
                        </div>

                        <!-- 3. Receiver Information Tab -->
                        <div x-show="activeTab === 'receiver'" x-transition.opacity x-cloak class="space-y-5" x-data="{
                                 receiverOpen: false,
                                 receiverQuery: '',
                                 receiverResults: [],
                                 receiverLoading: false,
                                 selectedReceiver: null,
                                 receiverName: @js(old('receiver_name', '')),
                                 receiverContactPerson: @js(old('receiver_contact_person', '')),
                                 receiverPhone: @js(old('receiver_phone', '')),
                                 receiverEmail: @js(old('receiver_email', '')),
                                 receiverAddress: @js(old('receiver_address', '')),
                                 searchTimeout: null,
                                 fetchReceivers() {
                                     this.receiverLoading = true;
                                     fetch(`{{ route('admin.receivers.search') }}?q=${encodeURIComponent(this.receiverQuery)}`)
                                         .then(res => res.json())
                                         .then(data => {
                                             this.receiverResults = data;
                                             this.receiverLoading = false;
                                         })
                                         .catch(() => {
                                             this.receiverResults = [];
                                             this.receiverLoading = false;
                                         });
                                 },
                                 openDropdown() {
                                     this.receiverOpen = !this.receiverOpen;
                                     if (this.receiverOpen && this.receiverResults.length === 0) {
                                         this.fetchReceivers();
                                     }
                                 },
                                 onSearchInput() {
                                     clearTimeout(this.searchTimeout);
                                     this.searchTimeout = setTimeout(() => this.fetchReceivers(), 250);
                                 },
                                 selectReceiver(receiver) {
                                     this.selectedReceiver = receiver;
                                     this.receiverName = receiver.name || '';
                                     this.receiverContactPerson = receiver.contact_person || '';
                                     this.receiverPhone = receiver.phone || '';
                                     this.receiverEmail = receiver.email || '';
                                     this.receiverAddress = receiver.address || '';
                                     this.receiverOpen = false;
                                 },
                                 clearReceiver() {
                                     this.selectedReceiver = null;
                                     this.receiverName = '';
                                     this.receiverContactPerson = '';
                                     this.receiverPhone = '';
                                     this.receiverEmail = '';
                                     this.receiverAddress = '';
                                     this.receiverQuery = '';
                                 }
                             }" @keydown.escape.window="receiverOpen = false">

                            <!-- Select Saved Receiver Dropdown -->
                            <div class="relative pb-4 border-b border-slate-100">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-fin-navy">
                                        Select Saved Receiver
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <span x-show="selectedReceiver" x-cloak
                                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span x-text="'Selected: ' + (selectedReceiver?.name || '')"></span>
                                        </span>
                                        <button type="button" x-show="selectedReceiver" x-cloak @click="clearReceiver()"
                                            class="text-xs font-bold text-fin-red hover:underline">
                                            Clear Selection
                                        </button>
                                    </div>
                                </div>

                                <div class="relative" @click.outside="receiverOpen = false">
                                    <button type="button" @click="openDropdown()"
                                        class="w-full flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-fin-surface px-4 py-3 text-sm text-left hover:border-fin-navy/40 focus:outline-none focus:ring-2 focus:ring-fin-navy/20 transition-colors">
                                        <span class="flex items-center gap-2.5 text-slate-500 truncate">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                            <span
                                                x-text="selectedReceiver ? (selectedReceiver.name + ' (' + selectedReceiver.phone + ')') : 'Search receiver name or phone...'"
                                                :class="selectedReceiver ? 'text-fin-charcoal font-semibold' : 'text-slate-400'"></span>
                                        </span>
                                        <svg :class="receiverOpen ? 'rotate-180' : ''"
                                            class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <!-- Dropdown Panel -->
                                    <div x-show="receiverOpen" x-cloak x-transition.opacity
                                        class="absolute z-30 mt-2 w-full rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
                                        <div class="p-2.5 border-b border-slate-100 bg-fin-surface/60">
                                            <div class="relative">
                                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                                <input type="text" x-model="receiverQuery" @input="onSearchInput()"
                                                    placeholder="Search receiver name or phone..."
                                                    class="w-full rounded-lg border-slate-200 bg-white pl-9 pr-3 py-2 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                            </div>
                                        </div>

                                        <div class="max-h-60 overflow-y-auto divide-y divide-slate-100">
                                            <div x-show="receiverLoading"
                                                class="px-4 py-4 text-center text-xs text-slate-500">
                                                Searching receivers...
                                            </div>

                                            <template x-if="!receiverLoading && receiverResults.length === 0">
                                                <div class="px-4 py-4 text-center text-xs text-slate-500"
                                                    x-text="receiverQuery.trim() !== '' ? 'No receiver found' : 'No saved receivers yet'">
                                                </div>
                                            </template>

                                            <template x-for="receiver in receiverResults" :key="receiver.id">
                                                <button type="button" @click="selectReceiver(receiver)"
                                                    class="w-full text-left px-4 py-3 hover:bg-fin-surface transition-colors flex items-center justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-bold text-fin-navy truncate"
                                                            x-text="receiver.name"></p>
                                                        <p class="text-xs text-slate-500 truncate"
                                                            x-text="receiver.phone + (receiver.email ? ' • ' + receiver.email : '')">
                                                        </p>
                                                    </div>
                                                    <span
                                                        class="text-xs font-semibold text-fin-red shrink-0">Select</span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="receiver_name"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Company
                                        Name</label>
                                    <input id="receiver_name" name="receiver_name" type="text" x-model="receiverName"
                                        placeholder="Enter company name"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="receiver_contact_person"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Contact
                                        Person</label>
                                    <input id="receiver_contact_person" name="receiver_contact_person" type="text"
                                        x-model="receiverContactPerson" placeholder="Enter contact person"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="receiver_phone"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Phone</label>
                                    <input id="receiver_phone" name="receiver_phone" type="text" x-model="receiverPhone"
                                        placeholder="Enter phone number"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="receiver_email"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Email</label>
                                    <input id="receiver_email" name="receiver_email" type="email"
                                        x-model="receiverEmail" placeholder="receiver@email.com"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                </div>
                                <div>
                                    <label for="receiver_address"
                                        class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">Address</label>
                                    <textarea id="receiver_address" name="receiver_address" rows="2"
                                        x-model="receiverAddress" placeholder="Enter receiver address"
                                        class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy"></textarea>
                                </div>
                            </div>

                            <input type="hidden" name="show_receiver_info" value="1">
                        </div>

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