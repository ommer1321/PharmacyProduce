@extends('layouts.app')

@section('title', __('messages.register_title'))

@section('content')
<div class="max-w-md mx-auto px-4 py-10 md:py-16">
    <div class="card p-8">
        <div class="w-14 h-14 rounded-2xl bg-accent/20 flex items-center justify-center mb-6">
            <svg class="w-7 h-7 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        </div>
        <h1 class="page-title mb-6">{{ __('messages.register_title') }}</h1>
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('messages.name') }}</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('messages.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input">
                @error('email')<p class="text-red-600 text-sm mt-2 font-medium">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('messages.password') }}</label>
                <input type="password" name="password" required class="input">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('messages.password_confirm') }}</label>
                <input type="password" name="password_confirmation" required class="input">
            </div>
            <button type="submit" class="btn btn-primary btn-block">{{ __('nav.register') }}</button>
        </form>
        <p class="text-sm text-center mt-6 text-slate-600">
            {{ __('messages.has_account') }}
            <a href="{{ route('login') }}" class="font-bold text-brand">{{ __('nav.login') }}</a>
        </p>
    </div>
</div>
@endsection
