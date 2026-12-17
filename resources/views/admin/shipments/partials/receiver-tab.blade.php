@props([
    'shipment' => null,
])

<div x-show="activeTab === 'receiver'" x-transition.opacity x-cloak class="space-y-5" x-data="{
         receiverOpen: false,
         receiverQuery: '',
         receiverResults: [],
         receiverLoading: false,
         selectedReceiver: null,
         receiverName: @js(old('receiver_name', $shipment?->receiver_name ?? '')),
         receiverContactPerson: @js(old('receiver_contact_person', $shipment?->receiver_contact_person ?? '')),
         receiverPhone: @js(old('receiver_phone', $shipment?->receiver_phone ?? '')),
         receiverEmail: @js(old('receiver_email', $shipment?->receiver_email ?? '')),
         receiverAddress: @js(old('receiver_address', $shipment?->receiver_address ?? '')),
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
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-fin-navy truncate"
                                    x-text="receiver.name"></p>
                                <p class="text-xs text-slate-500 truncate"
                                    x-text="receiver.phone + (receiver.email ? ' • ' + receiver.email : '')">
                                </p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span x-show="receiver.contact_person"
                                    class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-xs font-medium text-slate-600 max-w-[140px] sm:max-w-[200px] truncate"
                                    x-text="receiver.contact_person"></span>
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
