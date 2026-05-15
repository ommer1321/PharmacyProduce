@extends('layouts.app')

@section('title', __('messages.login_title'))

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-xl border p-8">
        <h1 class="text-xl font-bold mb-6">{{ __('messages.login_title') }}</h1>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-4 py-2">
                @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.password') }}</label>
                <input type="password" name="password" required class="w-full border rounded-lg px-4 py-2">
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> {{ __('messages.remember') }}</label>
            <button type="submit" class="w-full bg-brand text-white py-2.5 rounded-lg">{{ __('nav.login') }}</button>
        </form>
        <p class="text-sm text-center mt-4 text-slate-600">{{ __('messages.no_account') }} <a href="{{ route('register') }}" class="text-brand">{{ __('nav.register') }}</a></p>
    </div>
</div>
@endsection
