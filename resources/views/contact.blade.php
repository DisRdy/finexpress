@extends('layouts.main')

@section('title', 'Contact — FIN Express | Hubungi Kami')

@section('content')
    <!-- Page Header / Hero Banner -->
    <section class="relative overflow-hidden bg-fin-navy text-white py-20 lg:py-24">
        <div class="absolute inset-0 bg-cover bg-center opacity-25"
             style="background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-fin-navy-dark via-fin-navy/90 to-fin-red/40"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <nav class="flex items-center gap-2 text-xs sm:text-sm font-medium text-slate-300 mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span>/</span>
                <span class="text-white font-semibold">Contact</span>
            </nav>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">Contact</h1>
            <p class="mt-4 text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                Tim kami siap membantu kebutuhan pengiriman lokal, domestik, maupun internasional Anda. Hubungi kami melalui saluran di bawah ini.
            </p>
        </div>
    </section>

    <!-- Section 1: Contact Info & FAQ Categories (4-Column Grid) -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- 1. Email -->
                <a href="mailto:fxpcsdps@finexpress.co.id"
                   class="reveal group rounded-2xl border border-slate-200/80 bg-white p-7 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-slate-200/60 hover:border-fin-navy/30">
                    <div class="w-12 h-12 rounded-xl bg-fin-navy/10 text-fin-navy flex items-center justify-center mb-5 group-hover:bg-fin-navy group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-fin-navy">Email</h2>
                    <p class="mt-2 text-sm font-medium text-slate-600 break-all group-hover:text-fin-red transition-colors">
                        fxpcsdps@finexpress.co.id
                    </p>
                </a>

                <!-- 2. Phone -->
                <a href="tel:0361756971"
                   class="reveal group rounded-2xl border border-slate-200/80 bg-white p-7 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-slate-200/60 hover:border-fin-navy/30">
                    <div class="w-12 h-12 rounded-xl bg-fin-navy/10 text-fin-navy flex items-center justify-center mb-5 group-hover:bg-fin-navy group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-fin-navy">Phone</h2>
                    <p class="mt-2 text-sm font-semibold text-slate-600 group-hover:text-fin-red transition-colors">
                        0361-756971
                    </p>
                </a>

                <!-- 3. Location -->
                <div class="reveal group rounded-2xl border border-slate-200/80 bg-white p-7 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-slate-200/60 hover:border-fin-navy/30">
                    <div class="w-12 h-12 rounded-xl bg-fin-navy/10 text-fin-navy flex items-center justify-center mb-5 group-hover:bg-fin-navy group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-fin-navy">Location</h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        FIN Logistics Building 3rd Floor, Jl. By Pass Ngurah Rai, Simpang Dewa Ruci No. 11, Kuta 80361, Bali, Indonesia
                    </p>
                </div>

                <!-- 4. FAQ Categories (Red Accent Card) -->
                <div id="faq" class="reveal rounded-2xl bg-fin-red text-white p-7 shadow-lg shadow-fin-red/20 transition-all duration-300 hover:-translate-y-1.5">
                    <h2 class="text-lg font-bold text-white mb-4">FAQ Categories</h2>
                    <ul class="space-y-2.5 text-sm">
                        <li>
                            <a href="https://wa.me/6281337537671?text=Halo%20FIN%20Express%2C%20saya%20ingin%20bertanya%20tentang%20Shipping%20Online."
                               target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between text-white/90 hover:text-white transition-colors group">
                                <span>Shipping Online</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6281337537671?text=Halo%20FIN%20Express%2C%20saya%20ingin%20bertanya%20tentang%20Duties%20and%20Taxes."
                               target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between text-white/90 hover:text-white transition-colors group">
                                <span>Duties and Taxes</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6281337537671?text=Halo%20FIN%20Express%2C%20saya%20ingin%20bertanya%20tentang%20Return%20Shipments."
                               target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between text-white/90 hover:text-white transition-colors group">
                                <span>Return Shipments</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6281337537671?text=Halo%20FIN%20Express%2C%20saya%20ingin%20bertanya%20tentang%20Payment%20and%20Billing."
                               target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between text-white/90 hover:text-white transition-colors group">
                                <span>Payment and Billing</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Office Locations & Get In Touch Form (2-Column Grid) -->
    <section class="py-16 bg-fin-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <!-- Left: Office Locations -->
                <div class="lg:col-span-5 space-y-6 reveal">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm">
                        <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Office Locations</span>
                        <h2 class="mt-2 text-2xl font-extrabold text-fin-navy">FIN Logistics Building 3rd Floor</h2>
                        <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                            Jl. By Pass Ngurah Rai, Simpang Dewa Ruci No. 11, Kuta 80361, Bali, Indonesia
                        </p>

                        <div class="mt-6 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 h-56">
                            <iframe
                                title="FIN Express Office Location"
                                src="https://www.google.com/maps?q=Simpang+Dewa+Ruci+Kuta+Bali&output=embed"
                                class="w-full h-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>

                        <a href="https://maps.google.com/?q=Simpang+Dewa+Ruci+No.+11+Kuta+Bali"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-6 w-full inline-flex items-center justify-center gap-2 rounded-xl border-2 border-fin-navy px-5 py-3 text-sm font-semibold text-fin-navy hover:bg-fin-navy hover:text-white transition-all duration-200 group">
                            <span>Open in Google Maps</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right: Get In Touch Form -->
                <div class="lg:col-span-7 reveal">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-8 sm:p-10 shadow-sm">
                        <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Send a Message</span>
                        <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-fin-navy">Get In Touch</h2>
                        <p class="mt-2 text-sm text-slate-600">
                            Isi formulir di bawah ini dan tim kami akan segera merespons pertanyaan Anda.
                        </p>

                        @if (session('success'))
                            <div class="mt-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-sm font-medium text-emerald-800">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="mt-6 space-y-5">
                            @csrf

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">Name *</label>
                                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                                           placeholder="Nama lengkap Anda"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    @error('name')
                                        <p class="mt-1 text-xs text-fin-red">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">Phone *</label>
                                    <input id="phone" name="phone" type="text" required value="{{ old('phone') }}"
                                           placeholder="Contoh: +62813..."
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    @error('phone')
                                        <p class="mt-1 text-xs text-fin-red">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">Email *</label>
                                    <input id="email" name="email" type="email" required value="{{ old('email') }}"
                                           placeholder="nama@email.com"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    @error('email')
                                        <p class="mt-1 text-xs text-fin-red">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">Subject *</label>
                                    <input id="subject" name="subject" type="text" required value="{{ old('subject') }}"
                                           placeholder="Topik pesan Anda"
                                           class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                    @error('subject')
                                        <p class="mt-1 text-xs text-fin-red">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="message" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">Message *</label>
                                <textarea id="message" name="message" rows="4" required
                                          placeholder="Tuliskan detail kebutuhan pengiriman atau pertanyaan Anda..."
                                          class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-xs text-fin-red">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-fin-red px-6 py-4 text-sm font-bold uppercase tracking-wider text-white hover:bg-fin-red-dark transition-all duration-200 shadow-md shadow-fin-red/20">
                                <span>Send</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Customer Services CTA Banner -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal rounded-3xl bg-fin-surface border border-slate-200/80 p-8 sm:p-12 shadow-sm"
                 x-data="{
                    topic: 'Layanan Pengiriman Lokal (ANTRE / BEST / LAGAS)',
                    get whatsappUrl() {
                        const text = `Halo FIN Express, saya ingin bertanya mengenai: ${this.topic}`;
                        return `https://wa.me/6281337537671?text=${encodeURIComponent(text)}`;
                    }
                 }">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-fin-red">Need Assistance?</span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-fin-navy">Customer Services</h2>
                        <p class="text-slate-600 text-sm sm:text-base">
                            Pilih topik layanan yang ingin Anda tanyakan, lalu klik <strong>ASK NOW</strong> untuk terhubung langsung dengan tim kami.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            <label for="cs-topic-contact" class="sr-only">Pilih Topik Layanan</label>
                            <select id="cs-topic-contact"
                                    x-model="topic"
                                    class="flex-1 rounded-xl border-slate-200 bg-white px-4 py-3.5 text-sm font-medium text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                                <option value="Layanan Pengiriman Lokal (ANTRE / BEST / LAGAS)">Layanan Pengiriman Lokal (ANTRE / BEST / LAGAS)</option>
                                <option value="Pengiriman Domestik (Seluruh Indonesia)">Pengiriman Domestik (Seluruh Indonesia)</option>
                                <option value="Pengiriman Internasional & Customs">Pengiriman Internasional &amp; Customs</option>
                                <option value="Permintaan Pick Up / Penjemputan Paket">Permintaan Pick Up / Penjemputan Paket</option>
                                <option value="Cek Resi & Keluhan Pengiriman">Cek Resi &amp; Keluhan Pengiriman</option>
                            </select>
                            <a :href="whatsappUrl"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-fin-red px-7 py-3.5 text-sm font-bold uppercase tracking-wider text-white hover:bg-fin-red-dark transition-all duration-200 shadow-md shadow-fin-red/20 group">
                                <span>ASK NOW</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fin-navy/10 text-fin-navy flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">CUSTOMER CARE</p>
                                <p class="text-sm font-bold text-fin-navy mt-0.5">+6281337537671</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fin-navy/10 text-fin-navy flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">CUSTOMER EMAIL</p>
                                <p class="text-sm font-bold text-fin-navy mt-0.5 break-all">fxpcsdps@finexpress.co.id</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
