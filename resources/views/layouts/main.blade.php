<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'FIN Express — Trusted courier, expedition, and cargo services from Bali to all of Indonesia and worldwide. Passion for Perfection.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="FIN Express">
    <meta property="og:title" content="@yield('title', 'FIN Express — Passion for Perfection')">
    <meta property="og:description" content="@yield('meta_description', 'FIN Express — Trusted courier, expedition, and cargo services from Bali to all of Indonesia and worldwide. Passion for Perfection.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('LogoFIN.svg') }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', 'FIN Express — Passion for Perfection')">
    <meta name="twitter:description" content="@yield('meta_description', 'FIN Express — Trusted courier, expedition, and cargo services from Bali to all of Indonesia and worldwide. Passion for Perfection.')">

    <title>@yield('title', 'FIN Express — Passion for Perfection')</title>

    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "Organization",
            "name": "FIN Express",
            "url": "{{ url('/') }}",
            "logo": "{{ asset('LogoFIN.svg') }}"
        }
    </script>

    <link rel="icon" type="image/svg+xml" href="{{ asset('LogoFIN.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-fin-charcoal font-sans selection:bg-fin-red selection:text-white overflow-x-hidden">
    <div x-data="{ scrolled: false, mobileMenuOpen: false }"
         @scroll.window="scrolled = window.scrollY > 20">

        <!-- Sticky Navbar -->
        <header :class="scrolled
                    ? 'bg-white/85 backdrop-blur-md shadow-sm border-b border-slate-200/70'
                    : 'bg-white border-b border-slate-100'"
                class="sticky top-0 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="flex items-center shrink-0 focus:outline-none">
                        <img src="{{ asset('LOGOFINEXPRESS_BGR.svg') }}"
                             alt="FIN Express Logo"
                             class="h-48 sm:h-48 w-auto object-contain">
                    </a>

                    <!-- Desktop Navigation -->
                    <nav class="hidden md:flex items-center gap-6 lg:gap-8" aria-label="Main Navigation">
                        <a href="{{ route('home') }}" class="text-sm font-semibold whitespace-nowrap transition-colors {{ request()->routeIs('home') ? 'text-fin-red' : 'text-fin-charcoal hover:text-fin-red' }}">Home</a>
                        <a href="{{ route('services') }}" class="text-sm font-semibold whitespace-nowrap transition-colors {{ request()->routeIs('services') ? 'text-fin-red' : 'text-fin-charcoal hover:text-fin-red' }}">Services</a>
                        <a href="{{ route('terms') }}" class="text-sm font-semibold whitespace-nowrap transition-colors {{ request()->routeIs('terms') ? 'text-fin-red' : 'text-fin-charcoal hover:text-fin-red' }}">Terms &amp; Conditions</a>
                        <a href="{{ route('coverage') }}" class="text-sm font-semibold whitespace-nowrap transition-colors {{ request()->routeIs('coverage') ? 'text-fin-red' : 'text-fin-charcoal hover:text-fin-red' }}">Coverage</a>
                        <a href="{{ route('tracking') }}" class="text-sm font-semibold whitespace-nowrap transition-colors {{ request()->routeIs('tracking') ? 'text-fin-red' : 'text-fin-charcoal hover:text-fin-red' }}">Tracking</a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap transition-all duration-200 shadow-sm hover:shadow group {{ request()->routeIs('contact') ? 'bg-fin-navy text-white' : 'bg-fin-red text-white hover:bg-fin-red-dark' }}">
                            <span>Contact</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </nav>

                    <!-- Mobile Hamburger Button -->
                    <button type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            :aria-expanded="mobileMenuOpen"
                            aria-label="Toggle navigation menu"
                            class="md:hidden inline-flex items-center justify-center p-2.5 rounded-lg text-fin-charcoal hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-fin-navy/30 transition-colors">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

        </header>

        <!-- Mobile Right Sidebar Overlay & Drawer -->
        <div x-show="mobileMenuOpen"
             x-cloak
             class="fixed inset-0 z-50 md:hidden"
             role="dialog"
             aria-modal="true"
             aria-label="Mobile Navigation">
            <!-- Backdrop -->
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileMenuOpen = false"
                 class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>

            <!-- Right Sidebar Panel -->
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="fixed inset-y-0 right-0 w-72 max-w-[80vw] bg-white shadow-2xl flex flex-col justify-between p-6 overflow-y-auto">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <span class="text-sm font-bold uppercase tracking-wider text-fin-navy">Menu</span>
                        <button type="button"
                                @click="mobileMenuOpen = false"
                                aria-label="Close navigation menu"
                                class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-fin-charcoal transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <nav class="mt-6 space-y-1.5">
                        <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-xl text-base font-semibold transition-colors {{ request()->routeIs('home') ? 'bg-fin-red/10 text-fin-red' : 'text-fin-charcoal hover:bg-slate-50 hover:text-fin-red' }}">Home</a>
                        <a href="{{ route('services') }}" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-xl text-base font-semibold transition-colors {{ request()->routeIs('services') ? 'bg-fin-red/10 text-fin-red' : 'text-fin-charcoal hover:bg-slate-50 hover:text-fin-red' }}">Services</a>
                        <a href="{{ route('terms') }}" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-xl text-base font-semibold transition-colors {{ request()->routeIs('terms') ? 'bg-fin-red/10 text-fin-red' : 'text-fin-charcoal hover:bg-slate-50 hover:text-fin-red' }}">Terms &amp; Conditions</a>
                        <a href="{{ route('coverage') }}" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-xl text-base font-semibold transition-colors {{ request()->routeIs('coverage') ? 'bg-fin-red/10 text-fin-red' : 'text-fin-charcoal hover:bg-slate-50 hover:text-fin-red' }}">Coverage</a>
                        <a href="{{ route('tracking') }}" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-xl text-base font-semibold transition-colors {{ request()->routeIs('tracking') ? 'bg-fin-red/10 text-fin-red' : 'text-fin-charcoal hover:bg-slate-50 hover:text-fin-red' }}">Tracking</a>
                        <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="block mt-4 px-4 py-3 rounded-xl text-center text-base font-semibold transition-colors {{ request()->routeIs('contact') ? 'bg-fin-navy text-white' : 'bg-fin-red text-white hover:bg-fin-red-dark' }}">Contact Us</a>
                    </nav>
                </div>

                <div class="pt-6 border-t border-slate-100 text-xs text-slate-400">
                    <p class="font-semibold text-fin-navy">FIN Express</p>
                    <p class="mt-1">0361-756971 &bull; +6281337537671</p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer id="contact" class="bg-fin-charcoal text-slate-300 pt-16 pb-8 border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
                    <!-- Brand Summary -->
                    <div class="space-y-4">
                        <a href="{{ route('home') }}" class="relative h-12 inline-flex items-center focus:outline-none">
                            <span class="absolute left-[5%] w-11 h-5 sm:w-12 sm:h-5 rounded-full bg-white pointer-events-none"></span>
                            <img src="{{ asset('LOGOFINEXPRESS_BGR.svg') }}"
                                 alt="FIN Express"
                                 class="relative z-10 h-40 sm:h-44 w-auto object-contain">
                        </a>
                        <p class="text-sm leading-relaxed text-slate-400">
                            Your trusted logistics, courier, and cargo partner from Bali to all of Indonesia and worldwide with a commitment to <span class="text-white font-semibold">Passion for Perfection</span>.
                        </p>
                    </div>

                    <!-- Information -->
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Information</h3>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">FAQ</a></li>
                            <li><a href="{{ route('terms') }}" class="hover:text-white transition-colors">Terms &amp; Condition</a></li>
                            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                            <li><a href="{{ route('coverage') }}" class="hover:text-white transition-colors">Additional Information</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Accessibility</a></li>
                        </ul>
                    </div>

                    <!-- Services -->
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Services</h3>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">ANTRE (Antaran Reguler)</a></li>
                            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">BEST (Besok Sampai Tujuan)</a></li>
                            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">LAGAS (Langsung di Gas)</a></li>
                            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">International Courier Services</a></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Contact</h3>
                        <ul class="space-y-3 text-sm text-slate-400">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-fin-red shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>FIN Logistics Building 3rd Floor, Jl. By Pass Ngurah Rai, Simpang Dewa Ruci No. 11, Kuta 80361, Bali, Indonesia</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-fin-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <a href="tel:0361756971" class="hover:text-white transition-colors">0361-756971</a>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-fin-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <a href="mailto:fxpcsdps@finexpress.co.id" class="hover:text-white transition-colors">fxpcsdps@finexpress.co.id</a>
                            </li>
                        </ul>

                        <!-- Social Media Icons: Facebook, Instagram, TikTok -->
                        <div class="flex items-center gap-3 mt-5">
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook FIN Express" class="w-9 h-9 rounded-lg bg-slate-800 text-slate-300 hover:bg-fin-red hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                            </a>
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram FIN Express" class="w-9 h-9 rounded-lg bg-slate-800 text-slate-300 hover:bg-fin-red hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 2A3.75 3.75 0 004 7.75v8.5A3.75 3.75 0 007.75 20h8.5A3.75 3.75 0 0020 16.25v-8.5A3.75 3.75 0 0016.25 4h-8.5zm8.75 1.5a1 1 0 110 2 1 1 0 010-2zM12 7a5 5 0 110 10 5 5 0 010-10zm0 2a3 3 0 100 6 3 3 0 000-6z"/></svg>
                            </a>
                            <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" aria-label="TikTok FIN Express" class="w-9 h-9 rounded-lg bg-slate-800 text-slate-300 hover:bg-fin-red hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                    <p>Copyright &copy; {{ date('Y') }} FIN Express</p>
                    <p>Passion for Perfection &mdash; Bali, Domestic &amp; Worldwide Logistics</p>
                </div>
            </div>
        </footer>

        <!-- Floating WhatsApp Button -->
        <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 group">
            <span class="pointer-events-none absolute right-full mr-3 top-1/2 -translate-y-1/2 whitespace-nowrap rounded-lg bg-fin-charcoal px-3 py-1.5 text-xs font-semibold text-white opacity-0 shadow-lg transition-all duration-200 group-hover:opacity-100">
                Chat via WhatsApp
            </span>
            <a href="https://wa.me/6281337537671?text=Hello%20FIN%20Express%2C%20I%20would%20like%20to%20inquire%20about%20your%20shipping%20services."
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Chat with FIN Express on WhatsApp"
               class="flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg shadow-[#25D366]/30 transition-all duration-200 hover:-translate-y-1 hover:shadow-xl hover:bg-[#20BD5A]">
                <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.328-5.141-4.531-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/>
                </svg>
            </a>
        </div>
    </div>
</body>
</html>
