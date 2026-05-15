<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.app_name'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#0D6E6E', dark: '#0a5555', light: '#14a3a3' },
                        accent: '#E8A838',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    @include('partials.nav')

    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 px-4 py-3 text-center text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-b border-red-200 text-red-800 px-4 py-3 text-center text-sm">
            {{ session('error') }}
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-6xl mx-auto px-4 py-6 text-center text-sm text-slate-500">
            <p class="mb-2">{{ __('messages.disclaimer') }}</p>
            <p>&copy; {{ date('Y') }} {{ __('messages.app_name') }}</p>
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
