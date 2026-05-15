<nav class="bg-white border-b border-slate-200 sticky top-0 z-50" x-data="{ open: false }">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="font-bold text-brand text-lg">{{ __('messages.app_name') }}</a>

            <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('search') }}" class="hover:text-brand {{ request()->routeIs('search') ? 'text-brand' : 'text-slate-600' }}">{{ __('nav.search') }}</a>
                <a href="{{ route('compare') }}" class="hover:text-brand {{ request()->routeIs('compare') ? 'text-brand' : 'text-slate-600' }}">{{ __('nav.compare') }}</a>
                @auth
                    <a href="{{ route('account.favorites') }}" class="hover:text-brand text-slate-600">{{ __('nav.favorites') }}</a>
                    <a href="{{ route('account.history') }}" class="hover:text-brand text-slate-600">{{ __('nav.history') }}</a>
                    <a href="{{ route('account.reminders.index') }}" class="hover:text-brand text-slate-600">{{ __('nav.reminders') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-brand text-slate-600">{{ __('nav.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-brand text-slate-600">{{ __('nav.login') }}</a>
                    <a href="{{ route('register') }}" class="bg-brand text-white px-4 py-2 rounded-lg hover:bg-brand-dark">{{ __('nav.register') }}</a>
                @endauth
                @include('partials.locale-switcher')
            </div>

            <button @click="open = !open" class="md:hidden p-2 text-slate-600" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <div x-show="open" x-cloak class="md:hidden pb-4 space-y-2 border-t border-slate-100 pt-3">
            <a href="{{ route('search') }}" class="block py-2 text-slate-600">{{ __('nav.search') }}</a>
            <a href="{{ route('compare') }}" class="block py-2 text-slate-600">{{ __('nav.compare') }}</a>
            @auth
                <a href="{{ route('account.favorites') }}" class="block py-2 text-slate-600">{{ __('nav.favorites') }}</a>
                <a href="{{ route('account.history') }}" class="block py-2 text-slate-600">{{ __('nav.history') }}</a>
                <a href="{{ route('account.reminders.index') }}" class="block py-2 text-slate-600">{{ __('nav.reminders') }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="py-2 text-slate-600">{{ __('nav.logout') }}</button></form>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-slate-600">{{ __('nav.login') }}</a>
                <a href="{{ route('register') }}" class="block py-2 text-brand font-medium">{{ __('nav.register') }}</a>
            @endauth
            @include('partials.locale-switcher')
        </div>
    </div>
</nav>
<style>[x-cloak]{display:none!important}</style>
