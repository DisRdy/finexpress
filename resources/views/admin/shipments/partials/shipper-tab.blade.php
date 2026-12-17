@props([
    'shipment' => null,
])

<div x-show="activeTab === 'shipper'" x-transition.opacity class="space-y-5" x-data="{
         shipperOpen: false,
         shipperQuery: '',
         shipperResults: [],
         shipperLoading: false,
         selectedShipper: null,
         senderCode: @js(old('sender_code', $shipment?->sender_code ?? '')),
         senderName: @js(old('sender_name', $shipment?->sender_name ?? '')),
         senderContactName: @js(old('sender_contact_name', $shipment?->sender_contact_name ?? '')),
         senderPhone: @js(old('sender_phone', $shipment?->sender_phone ?? '')),
         senderEmail: @js(old('sender_email', $shipment?->sender_email ?? '')),
         senderAddress: @js(old('sender_address', $shipment?->sender_address ?? '')),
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
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-fin-navy truncate"
                                    x-text="shipper.name"></p>
                                <p class="text-xs text-slate-500 truncate"
                                    x-text="shipper.phone + (shipper.email ? ' • ' + shipper.email : '')">
                                </p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span x-show="shipper.contact_name"
                                    class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-xs font-medium text-slate-600 max-w-[140px] sm:max-w-[200px] truncate"
                                    x-text="shipper.contact_name"></span>
                                <span
                                    class="text-xs font-semibold text-fin-red shrink-0">Select</span>
                            </div>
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
