@extends('layouts.app')

@section('title', __('messages.app_name'))

@section('content')
<section class="bg-gradient-to-br from-brand to-brand-dark text-white py-16 md:py-24">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-3">{{ __('messages.app_name') }}</h1>
        <p class="text-white/80 mb-8">{{ __('messages.tagline') }}</p>
        <form action="{{ route('search') }}" method="GET" class="flex flex-wrap justify-center gap-2 max-w-xl mx-auto">
            <input type="search" name="q" value="{{ request('q') }}"
                   placeholder="{{ __('drugs.search_placeholder') }}"
                   class="flex-1 min-w-[200px] rounded-xl px-5 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-accent">
            <button type="submit" class="bg-accent text-slate-900 font-semibold px-6 py-3 rounded-xl hover:bg-amber-400">
                {{ __('nav.search') }}
            </button>
        </form>
        <div class="mt-4 flex justify-center">
            @include('partials.barcode-scanner')
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-12">
    <h2 class="text-xl font-bold text-slate-800 mb-6">{{ __('messages.recent_drugs') }}</h2>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($recentDrugs as $drug)
            @include('partials.drug-card', ['drug' => $drug])
        @empty
            <p class="text-slate-500 col-span-full">{{ __('drugs.no_results') }}</p>
        @endforelse
    </div>
</section>
@endsection
