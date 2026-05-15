@extends('layouts.app')

@section('title', __('messages.login_title'))

@section('content')
<div class="max-w-md mx-auto px-4 py-10 md:py-16">
    <div class="card p-8">
        <div class="w-14 h-14 rounded-2xl bg-brand/10 flex items-center justify-center mb-6">
            <svg class="w-7 h-7 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <h1 class="page-title mb-6">{{ __('messages.login_title') }}</h1>
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('messages.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input" autocomplete="email">
                @error('email')<p class="text-red-600 text-sm mt-2 font-medium">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('messages.password') }}</label>
                <input type="password" name="password" required class="input" autocomplete="current-password">
            </div>
            <label class="flex items-center gap-3 text-sm font-medium text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="w-5 h-5 rounded border-slate-300 text-brand focus:ring-brand">
                {{ __('messages.remember') }}
            </label>
            <button type="submit" class="btn btn-primary btn-block">{{ __('nav.login') }}</button>
        </form>
        <p class="text-sm text-center mt-6 text-slate-600">
            {{ __('messages.no_account') }}
            <a href="{{ route('register') }}" class="font-bold text-brand">{{ __('nav.register') }}</a>
        </p>
    </div>
</div>
@endsection
