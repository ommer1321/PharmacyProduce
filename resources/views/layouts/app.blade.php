<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0D6E6E">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.app_name'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#0D6E6E', dark: '#085656', light: '#14a3a3' },
                        accent: { DEFAULT: '#E8A838', dark: '#d4922a' },
                    },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    @include('partials.ui-styles')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-gradient-to-b from-slate-50 to-teal-50/30 text-slate-800 min-h-screen flex flex-col antialiased">
    @include('partials.nav')

    @if(session('success'))
        <div class="fixed top-20 left-4 right-4 md:left-auto md:right-6 md:max-w-sm z-[60]"
             x-data x-init="setTimeout(() => $el.remove(), 5000)">
            <div class="bg-emerald-600 text-white px-4 py-3.5 rounded-2xl shadow-lg flex items-center gap-3 text-sm font-medium">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="fixed top-20 left-4 right-4 md:left-auto md:right-6 md:max-w-sm z-[60]"
             x-data x-init="setTimeout(() => $el.remove(), 6000)">
            <div class="bg-red-600 text-white px-4 py-3.5 rounded-2xl shadow-lg flex items-center gap-3 text-sm font-medium">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1 safe-bottom">
        @yield('content')
    </main>

    @include('partials.mobile-nav')

    <footer class="hidden md:block bg-white/80 backdrop-blur border-t border-slate-200/80 mt-auto">
        <div class="max-w-6xl mx-auto px-4 py-6 text-center text-sm text-slate-500">
            <p class="mb-1 max-w-2xl mx-auto leading-relaxed">{{ __('messages.disclaimer') }}</p>
            <p class="text-slate-400">&copy; {{ date('Y') }} {{ __('messages.app_name') }}</p>
        </div>
    </footer>

    @stack('scripts')
    @auth
    <script>
    (function checkRemindersGlobal() {
        if (!('Notification' in window) || Notification.permission !== 'granted') return;
        fetch('{{ route('account.reminders.feed') }}', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
            .then(r => r.json()).then(reminders => {
                const now = new Date();
                const day = now.getDay() === 0 ? 7 : now.getDay();
                const hm = String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0');
                reminders.forEach(r => {
                    if (!r.days.includes(day) || r.time !== hm) return;
                    const key = 'rx-reminder-' + r.id + '-' + now.toDateString() + '-' + hm;
                    if (sessionStorage.getItem(key)) return;
                    sessionStorage.setItem(key, '1');
                    new Notification(@json(__('reminders.notification_title')), { body: r.name + (r.dose ? ' — ' + r.dose : '') });
                });
            });
    })();
    setInterval(checkRemindersGlobal, 60000);
    </script>
    @endauth
</body>
</html>
