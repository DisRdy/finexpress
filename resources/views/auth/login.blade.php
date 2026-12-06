<x-guest-layout>
    <div class="mb-6 h-16 flex items-center justify-center">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center focus:outline-none">
            <img src="{{ asset('LOGOFINEXPRESS_BGR.svg') }}"
                 alt="FIN Express Logo"
                 class="h-48 sm:h-64 w-auto object-contain">
        </a>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">
                {{ __('Email') }}
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="admin@finexpress.co.id"
                   class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm text-fin-charcoal placeholder-slate-400 focus:border-fin-navy focus:ring-fin-navy">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-2">
                {{ __('Password') }}
            </label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 py-3 text-sm text-fin-charcoal placeholder-slate-400 focus:border-fin-navy focus:ring-fin-navy">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="rounded border-slate-300 text-fin-red shadow-sm focus:ring-fin-red">
                <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-fin-navy hover:text-fin-red transition-colors"
                   href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-fin-red px-6 py-3.5 text-sm font-bold uppercase tracking-wider text-white hover:bg-fin-red-dark transition-all duration-200 shadow-md shadow-fin-red/20">
            <span>{{ __('Log in') }}</span>
        </button>
    </form>
</x-guest-layout>
