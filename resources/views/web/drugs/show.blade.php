@extends('layouts.app')

@section('title', $drug->trade_name)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6 md:py-10 pb-28 md:pb-10">
    <a href="{{ route('search') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        {{ __('nav.search') }}
    </a>

    <div class="card p-6 md:p-8">
        <div class="flex flex-wrap items-start gap-3 mb-4">
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 flex-1 leading-tight">{{ $drug->trade_name }}</h1>
            @include('partials.prescription-badge', ['drug' => $drug])
        </div>

        @if($drug->ingredients->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-6">
                @foreach($drug->ingredients as $ing)
                    <span class="chip">{{ $ing->name }}</span>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-slate-50 rounded-2xl p-4">
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ __('prescription.type') }}</dt>
                <dd class="font-bold text-slate-800 mt-1 text-sm">{{ __('prescription.' . $drug->prescription_type) }}</dd>
            </div>
            <div class="bg-slate-50 rounded-2xl p-4">
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ __('drugs.pharmaceutical_form') }}</dt>
                <dd class="font-bold text-slate-800 mt-1 text-sm">{{ __('drugs.form_' . $drug->pharmaceutical_form) }}</dd>
            </div>
            @if($drug->barcode)
            <div class="bg-slate-50 rounded-2xl p-4 col-span-2">
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ __('drugs.barcode') }}</dt>
                <dd class="font-mono font-bold text-slate-800 mt-1">{{ $drug->barcode }}</dd>
            </div>
            @endif
            @if($drug->manufacturer)
            <div class="bg-slate-50 rounded-2xl p-4 col-span-2 sm:col-span-1">
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ __('drugs.manufacturer') }}</dt>
                <dd class="font-bold text-slate-800 mt-1 text-sm">{{ $drug->manufacturer }}</dd>
            </div>
            @endif
        </div>

        <div class="hidden md:flex flex-wrap gap-3">
            @if($prospectus)
                <a href="{{ route('drugs.prospectus', $drug) }}" class="btn btn-primary">{{ __('drugs.view_prospectus') }}</a>
            @endif
            @auth
                <form method="POST" action="{{ route('account.favorite.toggle', $drug) }}">@csrf
                    <button type="submit" class="btn btn-outline">{{ $isFavorite ? '★' : '☆' }} {{ __('nav.favorites') }}</button>
                </form>
                <a href="{{ route('account.reminders.index', ['drug_id' => $drug->id]) }}" class="btn btn-outline">⏰ {{ __('reminders.from_drug_page') }}</a>
            @endauth
        </div>
    </div>

    @auth
        @include('partials.note-form', ['drug' => $drug, 'note' => $note])
    @endauth
</div>

{{-- Mobil sabit aksiyon çubuğu --}}
<div class="md:hidden fixed bottom-16 left-0 right-0 z-40 px-4 pb-2">
    <div class="card p-3 flex gap-2 shadow-xl">
        @if($prospectus)
            <a href="{{ route('drugs.prospectus', $drug) }}" class="btn btn-primary flex-1 text-sm">{{ __('drugs.view_prospectus') }}</a>
        @endif
        @auth
            <form method="POST" action="{{ route('account.favorite.toggle', $drug) }}" class="flex-shrink-0">@csrf
                <button type="submit" class="btn btn-outline w-12 h-12 !min-h-0 !p-0 text-lg">{{ $isFavorite ? '★' : '☆' }}</button>
            </form>
        @endauth
    </div>
</div>
@endsection
