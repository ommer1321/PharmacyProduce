<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('nav.admin_panel')) — {{ __('messages.app_name') }}</title>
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
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-brand-dark text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="p-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg">{{ __('messages.app_name') }}</a>
                <p class="text-white/60 text-xs mt-1">{{ __('nav.admin_panel') }}</p>
            </div>
            <nav class="flex-1 p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : 'hover:bg-white/10' }}">
                    {{ __('nav.dashboard') }}
                </a>
                <a href="{{ route('admin.drugs.index') }}"
                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.drugs.*') ? 'bg-white/20' : 'hover:bg-white/10' }}">
                    {{ __('nav.drugs') }}
                </a>
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 text-white/70">
                    ← {{ __('nav.home') }}
                </a>
            </nav>
            <div class="p-4 border-t border-white/10 text-sm text-white/70 space-y-2">
                <p>{{ auth()->user()->name ?? '' }}</p>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-white/80 hover:text-white text-xs">{{ __('nav.logout') }}</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between md:hidden">
                <span class="font-semibold text-brand">{{ __('nav.admin_panel') }}</span>
                <a href="{{ route('admin.drugs.index') }}" class="text-sm text-brand">{{ __('nav.drugs') }}</a>
            </header>

            @if(session('success'))
                <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border-b border-red-200 text-red-800 px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif

            <main class="flex-1 p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
