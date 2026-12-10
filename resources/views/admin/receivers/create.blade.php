<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Add New Receiver</h2>
                <p class="text-xs text-slate-500 mt-0.5">Tambahkan data penerima baru</p>
            </div>
            <a href="{{ route('admin.receivers.index') }}" class="text-sm font-semibold text-slate-600 hover:text-fin-navy">&larr; Back</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('admin.receivers.store') }}" method="POST"
                  class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                        Receiver Name <span class="text-fin-red">*</span>
                    </label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           placeholder="Enter receiver name"
                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                    @error('name') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="contact_person" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                        Contact Person
                    </label>
                    <input id="contact_person" name="contact_person" type="text" value="{{ old('contact_person') }}"
                           placeholder="Enter contact person"
                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                    @error('contact_person') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                            Phone <span class="text-fin-red">*</span>
                        </label>
                        <input id="phone" name="phone" type="text" required value="{{ old('phone') }}"
                               placeholder="e.g. +62813..."
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                        @error('phone') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                            Email (Optional)
                        </label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               placeholder="receiver@email.com"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                        @error('email') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                        Address <span class="text-fin-red">*</span>
                    </label>
                    <textarea id="address" name="address" rows="3" required placeholder="Enter full address"
                              class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">{{ old('address') }}</textarea>
                    @error('address') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-fin-red text-white text-sm font-bold hover:bg-fin-red-dark transition-colors shadow-sm">
                        Save Receiver
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
