@extends('layouts.app')

@section('title', $drug->trade_name . ' — ' . __('drugs.prospectus'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6" x-data="{ tab: 'sections', view: '{{ $viewMode }}' }">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('drugs.show', $drug) }}" class="text-sm text-brand hover:underline">← {{ $drug->trade_name }}</a>
            <h1 class="text-xl font-bold mt-1">{{ __('drugs.prospectus') }}</h1>
            @if($prospectus->published_at)
                <p class="text-xs text-slate-500">{{ __('drugs.last_updated') }}: {{ $prospectus->published_at->format('d.m.Y') }}</p>
            @endif
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="?view=simple" class="text-sm px-3 py-1 rounded-lg {{ $viewMode === 'simple' ? 'bg-brand text-white' : 'bg-slate-100' }}">{{ __('drugs.simple_view') }}</a>
            <a href="?view=professional" class="text-sm px-3 py-1 rounded-lg {{ $viewMode === 'professional' ? 'bg-brand text-white' : 'bg-slate-100' }}">{{ __('drugs.professional_view') }}</a>
            @auth
                <form method="POST" action="{{ route('account.favorite.toggle', $drug) }}">@csrf
                    <button class="text-sm border px-3 py-1 rounded-lg">{{ $isFavorite ? '★' : '☆' }}</button>
                </form>
            @endauth
        </div>
    </div>

    <div class="flex gap-2 mb-4 border-b">
        <button @click="tab='sections'" :class="tab==='sections' ? 'border-b-2 border-brand text-brand' : 'text-slate-500'" class="px-4 py-2 text-sm font-medium">{{ __('messages.sections_tab') }}</button>
        @if($prospectus->pdf_path)
            <button @click="tab='pdf'" :class="tab==='pdf' ? 'border-b-2 border-brand text-brand' : 'text-slate-500'" class="px-4 py-2 text-sm font-medium">{{ __('messages.pdf_tab') }}</button>
        @endif
    </div>

    <div x-show="tab==='sections'" class="flex flex-col lg:flex-row gap-6">
        <nav class="lg:w-56 flex-shrink-0">
            <p class="text-xs font-semibold text-slate-500 uppercase mb-2">{{ __('messages.table_of_contents') }}</p>
            <ul class="space-y-1 text-sm sticky top-20">
                @foreach($prospectus->sections as $section)
                    @if($viewMode === 'simple' && !in_array($section->section_key, ['dosage', 'adverse_effects', 'warnings', 'contraindications']))
                        @continue
                    @endif
                    @if(trim($section->content ?? '') !== '')
                        <li><a href="#{{ $section->section_key }}" class="text-slate-600 hover:text-brand block py-1">{{ __('sections.' . $section->section_key) }}</a></li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <article class="flex-1 space-y-8 min-w-0">
            @foreach($prospectus->sections as $section)
                @if($viewMode === 'simple' && !in_array($section->section_key, ['dosage', 'adverse_effects', 'warnings', 'contraindications', 'indications']))
                    @continue
                @endif
                @if(trim($section->content ?? '') === '')
                    @continue
                @endif
                <section id="{{ $section->section_key }}" class="bg-white rounded-xl border border-slate-200 p-6 scroll-mt-24">
                    <h2 class="text-lg font-bold text-brand mb-3">{{ __('sections.' . $section->section_key) }}</h2>
                    <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $section->content }}</div>
                </section>
            @endforeach
        </article>
    </div>

    @if($prospectus->pdf_path)
        <div x-show="tab==='pdf'" x-cloak class="bg-white rounded-xl border p-4">
            <iframe src="{{ route('drugs.pdf', $drug) }}" class="w-full h-[70vh] rounded-lg border"></iframe>
        </div>
    @endif

    @auth
        @include('partials.note-form', ['drug' => $drug, 'note' => $note])
    @endauth
</div>
@endsection
