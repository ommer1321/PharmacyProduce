@extends('layouts.app')

@section('title', __('messages.register_title'))

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-xl border p-8">
        <h1 class="text-xl font-bold mb-6">{{ __('messages.register_title') }}</h1>
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.name') }}</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-lg px-4 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-4 py-2">
                @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.password') }}</label>
                <input type="password" name="password" required class="w-full border rounded-lg px-4 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.password_confirm') }}</label>
                <input type="password" name="password_confirmation" required class="w-full border rounded-lg px-4 py-2">
            </div>
            <button type="submit" class="w-full bg-brand text-white py-2.5 rounded-lg">{{ __('nav.register') }}</button>
        </form>
        <p class="text-sm text-center mt-4 text-slate-600">{{ __('messages.has_account') }} <a href="{{ route('login') }}" class="text-brand">{{ __('nav.login') }}</a></p>
    </div>
</div>
@endsection
