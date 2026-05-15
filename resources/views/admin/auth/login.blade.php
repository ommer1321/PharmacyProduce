<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.admin_login_title') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{colors:{brand:{DEFAULT:'#0D6E6E',dark:'#0a5555'}}}}}</script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md">
        <h1 class="text-xl font-bold text-brand mb-2">{{ __('messages.admin_login_title') }}</h1>
        <p class="text-sm text-slate-500 mb-6">{{ __('messages.app_name') }}</p>
        @if(session('error'))<p class="text-red-600 text-sm mb-4">{{ session('error') }}</p>@endif
        @auth
            @unless(auth()->user()->isAdmin())
                <p class="text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-3 text-sm mb-4">
                    {{ auth()->user()->email }} — {{ __('messages.admin_required') }}
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf
                        <button type="submit" class="text-brand underline">{{ __('nav.logout') }}</button>
                    </form>
                </p>
            @endunless
        @endauth
        <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm mb-1">{{ __('messages.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-4 py-2">
                @error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm mb-1">{{ __('messages.password') }}</label>
                <input type="password" name="password" required class="w-full border rounded-lg px-4 py-2">
            </div>
            <button type="submit" class="w-full bg-brand text-white py-2.5 rounded-lg">{{ __('nav.login') }}</button>
        </form>
        <a href="{{ route('home') }}" class="block text-center text-sm text-slate-500 mt-4">← {{ __('nav.home') }}</a>
    </div>
</body>
</html>
