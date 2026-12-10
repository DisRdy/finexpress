<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-xl text-fin-navy leading-tight">Edit Shipper: {{ $shipper->name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui data pengirim</p>
            </div>
            <a href="{{ route('admin.shippers.index') }}" class="text-sm font-semibold text-slate-600 hover:text-fin-navy">&larr; Back</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('admin.shippers.update', $shipper) }}" method="POST"
                  class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                    <div class="sm:col-span-1">
                        <label for="code" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                            3 Letter
                        </label>
                        <input id="code" name="code" type="text" maxlength="10" value="{{ old('code', $shipper->code) }}"
                               placeholder="e.g. FIN"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm uppercase text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                        @error('code') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                            Company Name <span class="text-fin-red">*</span>
                        </label>
                        <input id="name" name="name" type="text" required value="{{ old('name', $shipper->name) }}"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                        @error('name') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="contact_name" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                        Contact Name
                    </label>
                    <input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name', $shipper->contact_name) }}"
                           placeholder="Enter contact name"
                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                    @error('contact_name') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                            Phone <span class="text-fin-red">*</span>
                        </label>
                        <input id="phone" name="phone" type="text" required value="{{ old('phone', $shipper->phone) }}"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                        @error('phone') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                            Email (Optional)
                        </label>
                        <input id="email" name="email" type="email" value="{{ old('email', $shipper->email) }}"
                               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                        @error('email') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
                        Address <span class="text-fin-red">*</span>
                    </label>
                    <textarea id="address" name="address" rows="3" required
                              class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">{{ old('address', $shipper->address) }}</textarea>
                    @error('address') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-fin-navy text-white text-sm font-bold hover:bg-fin-navy-dark transition-colors shadow-sm">
                        Update Shipper
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
