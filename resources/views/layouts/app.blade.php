<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FIN Express') }} — Dashboard</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('LogoFIN.svg') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body data-admin-auto-capitalize="true" class="font-sans antialiased bg-fin-surface text-fin-charcoal overflow-x-hidden">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
            <!-- Mobile Sidebar Backdrop -->
            <div x-show="sidebarOpen"
                 x-cloak
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

            <!-- Left Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                   class="fixed inset-y-0 left-0 z-50 w-64 bg-fin-charcoal text-white flex flex-col justify-between transition-transform duration-200 ease-out lg:static lg:inset-auto shrink-0">
                <div>
                    <!-- Brand Logo + Home Link -->
                    <div class="relative h-20 pl-3.5 pr-0 flex items-center justify-between border-b border-white/10">
                        <a href="{{ route('dashboard') }}" class="relative h-12 inline-flex items-center min-w-0 focus:outline-none">
                            <span class="absolute left-[5%] w-10 h-4 sm:w-11 sm:h-5 rounded-full bg-white pointer-events-none"></span>
                            <img src="{{ asset('LOGOFINEXPRESS_BGR.svg') }}" alt="FIN Express" class="relative z-10 h-36 sm:h-40 w-auto object-contain">
                        </a>
                        <div class="flex items-center gap-1 shrink-0 relative z-20">
                            <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu"
                                    class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                            <a href="{{ route('home') }}"
                               title="Lihat Halaman Utama (Home)"
                               aria-label="Halaman Utama FIN Express"
                               class="group relative flex items-center w-20 h-[70px] shrink-0 focus:outline-none">
                                <svg class="w-full h-full text-white pointer-events-none" viewBox="0 0 64 56" fill="currentColor" aria-hidden="true">
                                    <path d="M64 13.3 A16.48 16.48 0 0 1 40.13 13.43 A21 21 0 1 0 40.13 42.57 A16.48 16.48 0 0 1 64 42.7 Z"/>
                                </svg>
                                <svg class="w-7 h-7 text-fin-charcoal group-hover:text-fin-red group-hover:scale-110 transition-all duration-200 absolute left-[17px] top-1/2 -translate-y-1/2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M15.0 2.3 C15.2 6.0 17.5 7.9 19.3 8.9 C19.8 9.7 19.1 10.6 18.0 10.3 C15.6 9.8 13.5 7.8 11.7 7.7 C9.9 7.8 7.4 10.9 5.4 12.4 C4.4 12.9 3.6 12.0 4.3 11.1 C6.5 8.1 10.2 1.8 15.0 2.3 Z"/>
                                    <path d="M3.0 9.6 C4.2 8.2 5.5 7.0 6.9 5.9 C6.1 7.3 5.0 8.8 3.8 10.2 C3.3 10.6 2.6 10.0 3.0 9.6 Z"/>
                                    <rect x="10.0" y="11.8" width="1.5" height="1.5" rx="0.2"/>
                                    <rect x="12.0" y="11.8" width="1.5" height="1.5" rx="0.2"/>
                                    <rect x="10.0" y="13.8" width="1.5" height="1.5" rx="0.2"/>
                                    <rect x="12.0" y="13.8" width="1.5" height="1.5" rx="0.2"/>
                                    <path d="M6.8 18.7 C6.3 18.7 6.3 19.6 7.0 19.7 C11.4 20.0 14.5 21.7 18.2 21.7 C20.2 21.7 21.4 20.9 22.1 20.1 C20.2 18.1 19.6 15.6 19.5 12.7 C19.5 11.8 18.1 11.8 17.7 12.9 C17.1 14.6 17.2 16.7 17.1 17.8 C14.2 18.1 10.5 18.4 6.8 18.7 Z"/>
                                    <path d="M7.5 20.4 C7.0 20.4 7.0 21.1 7.6 21.1 L12.6 21.1 C11.2 20.6 9.4 20.4 7.5 20.4 Z"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Navigation Links -->
                    <nav class="p-4 space-y-1.5" aria-label="Sidebar Navigation">
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-fin-red text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M 3.1 1.5 L 8.5 1.5 Q 10.1 1.5 10.1 3.1 L 10.1 6.4 C 10.1 9.6 14.4 13.9 17.6 13.9 L 20.9 13.9 Q 22.5 13.9 22.5 15.5 L 22.5 20.9 Q 22.5 22.5 20.9 22.5 L 15.5 22.5 Q 13.9 22.5 13.9 20.9 L 13.9 17.6 C 13.9 14.4 9.6 10.1 6.4 10.1 L 3.1 10.1 Q 1.5 10.1 1.5 8.5 L 1.5 3.1 Q 1.5 1.5 3.1 1.5 Z"/>
                                <circle cx="18.2" cy="5.8" r="4.3"/>
                                <circle cx="5.8" cy="18.2" r="4.3"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <div x-data="{ open: localStorage.getItem('sidebar_tracking_open') !== null ? localStorage.getItem('sidebar_tracking_open') === 'true' : {{ request()->routeIs('admin.shipments.*') || request()->routeIs('admin.shipment-categories.*') || request()->routeIs('admin.tracking-categories.*') ? 'true' : 'false' }} }"
                             x-init="$watch('open', val => localStorage.setItem('sidebar_tracking_open', val))">
                            <button type="button"
                                    @click="open = !open"
                                    class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('admin.shipments.*') || request()->routeIs('admin.shipment-categories.*') || request()->routeIs('admin.tracking-categories.*') ? 'bg-white/15 text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                                <span class="flex items-center gap-3">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <span>Tracking / Resi</span>
                                </span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 -translate-y-1"
                                 x-cloak
                                 class="mt-1.5 ml-6 pl-3 border-l border-white/20 space-y-1">
                                <a href="{{ route('admin.shipments.create') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('admin.shipments.create') ? 'bg-fin-red text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span>Tambah Tracking</span>
                                </a>
                                <a href="{{ route('admin.shipments.index') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('admin.shipments.index') || request()->routeIs('admin.shipments.edit') ? 'bg-fin-red text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                    </svg>
                                    <span>Riwayat Tracking</span>
                                </a>
                                <a href="{{ route('admin.shipment-categories.index') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('admin.shipment-categories.*') ? 'bg-fin-red text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <span>Service</span>
                                </a>
                                <a href="{{ route('admin.tracking-categories.index') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('admin.tracking-categories.*') ? 'bg-fin-red text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                    </svg>
                                    <span>Shipment Categories</span>
                                </a>
                            </div>
                        </div>

                        <div x-data="{ open: localStorage.getItem('sidebar_autofill_open') !== null ? localStorage.getItem('sidebar_autofill_open') === 'true' : {{ request()->routeIs('admin.shippers.*') || request()->routeIs('admin.receivers.*') || request()->routeIs('admin.vendors.*') || request()->routeIs('admin.couriers.*') ? 'true' : 'false' }} }"
                             x-init="$watch('open', val => localStorage.setItem('sidebar_autofill_open', val))">
                            <button type="button"
                                    @click="open = !open"
                                    class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('admin.shippers.*') || request()->routeIs('admin.receivers.*') || request()->routeIs('admin.vendors.*') || request()->routeIs('admin.couriers.*') ? 'bg-white/15 text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                                <span class="flex items-center gap-2.5 whitespace-nowrap text-[13px]">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>Auto Fill Management</span>
                                </span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 -translate-y-1"
                                 x-cloak
                                 class="mt-1.5 ml-6 pl-3 border-l border-white/20 space-y-1">
                                <a href="{{ route('admin.shippers.index') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('admin.shippers.*') ? 'bg-fin-red text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                    </svg>
                                    <span>Data Shipper</span>
                                </a>
                                <a href="{{ route('admin.receivers.index') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('admin.receivers.*') ? 'bg-fin-red text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>Data Receiver</span>
                                </a>
                                <a href="{{ route('admin.vendors.index') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('admin.vendors.*') ? 'bg-fin-red text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span>Data Vendor</span>
                                </a>
                                <a href="{{ route('admin.couriers.index') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('admin.couriers.*') ? 'bg-fin-red text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/>
                                    </svg>
                                    <span>Data Courier</span>
                                </a>
                            </div>
                        </div>

                    </nav>
                </div>

                <!-- User & Logout -->
                <div class="p-4 border-t border-white/10 space-y-3">
                    <a href="{{ route('profile.edit') }}"
                       class="block px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('profile.*') ? 'bg-white/15' : 'hover:bg-white/10' }}">
                        <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-300 truncate">{{ Auth::user()->email }}</p>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 text-sm font-semibold text-white hover:bg-fin-red transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Mobile Top Bar -->
                <div class="lg:hidden bg-white border-b border-slate-200 px-4 h-16 flex items-center justify-between sticky top-0 z-30">
                    <button type="button" @click="sidebarOpen = true" aria-label="Open sidebar"
                            class="p-2 rounded-lg text-fin-charcoal hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <img src="{{ asset('LOGOFINEXPRESS_BGR.svg') }}" alt="FIN Express" class="h-20 w-auto object-contain">
                    <div class="w-10"></div>
                </div>

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white border-b border-slate-200/80">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @if (session('success'))
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 3000)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="fixed top-6 right-6 z-50 max-w-sm rounded-xl bg-fin-navy text-white px-5 py-3.5 shadow-xl border border-white/10 flex items-center gap-3">
                <p class="text-sm font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Reusable Delete Confirmation Modal -->
        <div x-data="{ open: false, message: '', targetForm: null }"
             x-on:open-confirm-modal.window="open = true; message = $event.detail.message; targetForm = $event.detail.form"
             x-on:keydown.escape.window="open = false"
             x-show="open"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-fin-charcoal/50 backdrop-blur-xs"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div @click.outside="open = false"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="w-full max-w-md rounded-2xl bg-white border border-slate-200/80 shadow-2xl p-6 space-y-5">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center shrink-0 text-fin-red">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-fin-navy">Konfirmasi Hapus</h3>
                        <p class="mt-1 text-sm text-slate-600" x-text="message"></p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button"
                            @click="open = false"
                            class="px-4 py-2 rounded-xl border border-slate-200 bg-fin-surface text-sm font-semibold text-fin-charcoal hover:bg-slate-100 transition">
                        Batal
                    </button>
                    <button type="button"
                            @click="open = false; if (targetForm) { targetForm.submit(); }"
                            class="px-4 py-2 rounded-xl bg-fin-red text-sm font-bold text-white hover:bg-red-700 shadow-sm transition">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </body>
</html>
