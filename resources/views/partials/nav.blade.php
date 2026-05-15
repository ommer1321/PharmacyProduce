<header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50" x-data="{ open: false }">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between h-14 md:h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand to-brand-dark flex items-center justify-center text-white font-bold text-sm shadow-md shadow-brand/30">Rx</span>
                <span class="font-bold text-slate-800 text-base md:text-lg group-hover:text-brand transition">{{ __('messages.app_name') }}</span>
            </a>

            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('drugs.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('drugs.index') ? 'bg-brand/10 text-brand' : 'text-slate-600 hover:bg-slate-100' }}">{{ __('nav.drugs') }}</a>
                <a href="{{ route('search') }}" class="px-4 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('search') ? 'bg-brand/10 text-brand' : 'text-slate-600 hover:bg-slate-100' }}">{{ __('nav.search') }}</a>
                <a href="{{ route('compare') }}" class="px-4 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('compare') ? 'bg-brand/10 text-brand' : 'text-slate-600 hover:bg-slate-100' }}">{{ __('nav.compare') }}</a>
                @auth
                    <a href="{{ route('account.favorites') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100">{{ __('nav.favorites') }}</a>
                    <a href="{{ route('account.reminders.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100">{{ __('nav.reminders') }}</a>
                @endauth
                @include('partials.locale-switcher')
                @guest
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-600">{{ __('nav.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm ml-1">{{ __('nav.register') }}</a>
                @else
                    <form method="POST" action="{{ route('logout') }}" class="ml-1">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-semibold text-slate-500 hover:text-red-600">{{ __('nav.logout') }}</button>
                    </form>
                @endguest
            </div>

            <button @click="open = !open" class="md:hidden w-11 h-11 flex items-center justify-center rounded-xl bg-slate-100 text-slate-700" aria-label="Menu">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div x-show="open" x-cloak x-transition class="md:hidden pb-4 border-t border-slate-100 pt-3 space-y-1">
            <a href="{{ route('drugs.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-semibold {{ request()->routeIs('drugs.index') ? 'bg-brand/10 text-brand' : 'text-slate-700' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                {{ __('nav.drugs') }}
            </a>
            <a href="{{ route('search') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-semibold {{ request()->routeIs('search') ? 'bg-brand/10 text-brand' : 'text-slate-700' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                {{ __('nav.search') }}
            </a>
            <a href="{{ route('compare') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-semibold text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                {{ __('nav.compare') }}
            </a>
            @auth
                <a href="{{ route('account.favorites') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-semibold text-slate-700">{{ __('nav.favorites') }}</a>
                <a href="{{ route('account.reminders.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-semibold text-slate-700">{{ __('nav.reminders') }}</a>
                <a href="{{ route('account.history') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-semibold text-slate-700">{{ __('nav.history') }}</a>
            @endauth
            <div class="px-4 py-2">@include('partials.locale-switcher')</div>
            @guest
                <div class="grid grid-cols-2 gap-2 px-2 pt-2">
                    <a href="{{ route('login') }}" class="btn btn-outline text-center">{{ __('nav.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary text-center">{{ __('nav.register') }}</a>
                </div>
            @else
                <form method="POST" action="{{ route('logout') }}" class="px-2 pt-2">@csrf
                    <button type="submit" class="btn btn-outline btn-block text-red-600 border-red-200">{{ __('nav.logout') }}</button>
                </form>
            @endguest
        </div>
    </div>
</header>
