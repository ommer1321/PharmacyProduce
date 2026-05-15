@extends('layouts.app')

@section('title', __('messages.app_name'))

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-brand via-brand to-brand-dark text-white pt-10 pb-16 md:pt-16 md:pb-24">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 right-10 w-64 h-64 rounded-full bg-white blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-accent blur-3xl"></div>
    </div>
    <div class="relative max-w-3xl mx-auto px-4 text-center">
        <p class="inline-flex items-center gap-2 bg-white/15 backdrop-blur rounded-full px-4 py-1.5 text-sm font-medium mb-4">
            <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
            {{ __('messages.tagline') }}
        </p>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-8">{{ __('messages.app_name') }}</h1>

        <form action="{{ route('search') }}" method="GET" class="max-w-xl mx-auto space-y-3">
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" name="q" value="{{ request('q') }}"
                       placeholder="{{ __('drugs.search_placeholder') }}"
                       class="input pl-12 text-slate-800 shadow-xl border-0">
            </div>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <button type="submit" class="btn btn-accent flex-1 sm:flex-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    {{ __('nav.search') }}
                </button>
                <div class="flex-1 sm:flex-none">@include('partials.barcode-scanner', ['variant' => 'hero'])</div>
            </div>
        </form>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10 md:py-14">
    <div class="flex items-center justify-between mb-6">
        <h2 class="page-title">{{ __('messages.recent_drugs') }}</h2>
        <a href="{{ route('drugs.index') }}" class="text-sm font-semibold text-brand">{{ __('drugs.all_drugs') }} →</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($recentDrugs as $drug)
            @include('partials.drug-card', ['drug' => $drug])
        @empty
            <p class="text-slate-500 col-span-full text-center py-8">{{ __('drugs.no_results') }}</p>
        @endforelse
    </div>
</section>

<p class="md:hidden text-center text-xs text-slate-400 px-6 pb-4 max-w-md mx-auto leading-relaxed">{{ __('messages.disclaimer') }}</p>
@endsection
