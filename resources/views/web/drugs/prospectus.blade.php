@extends('layouts.app')

@section('title', $drug->trade_name . ' — ' . __('drugs.prospectus'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 md:py-10" x-data="{ tab: 'sections' }">
    <a href="{{ route('drugs.show', $drug) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        {{ $drug->trade_name }}
    </a>

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="page-title">{{ __('drugs.prospectus') }}</h1>
            @if($prospectus->published_at)
                <p class="text-sm text-slate-500 mt-1">{{ __('drugs.last_updated') }}: {{ $prospectus->published_at->format('d.m.Y') }}</p>
            @endif
        </div>
        <div class="flex gap-2 p-1 bg-slate-100 rounded-2xl">
            <a href="?view=simple" class="flex-1 sm:flex-none text-center px-4 py-2.5 rounded-xl text-sm font-bold {{ $viewMode === 'simple' ? 'bg-white text-brand shadow-sm' : 'text-slate-600' }}">{{ __('drugs.simple_view') }}</a>
            <a href="?view=professional" class="flex-1 sm:flex-none text-center px-4 py-2.5 rounded-xl text-sm font-bold {{ $viewMode === 'professional' ? 'bg-white text-brand shadow-sm' : 'text-slate-600' }}">{{ __('drugs.professional_view') }}</a>
        </div>
    </div>

    <div class="flex gap-2 mb-6">
        <button @click="tab='sections'" :class="tab==='sections' ? 'bg-brand text-white shadow-md shadow-brand/30' : 'bg-white text-slate-600 border border-slate-200'" class="flex-1 sm:flex-none px-5 py-3 rounded-2xl text-sm font-bold transition">{{ __('messages.sections_tab') }}</button>
        @if($prospectus->pdf_path)
            <button @click="tab='pdf'" :class="tab==='pdf' ? 'bg-brand text-white shadow-md shadow-brand/30' : 'bg-white text-slate-600 border border-slate-200'" class="flex-1 sm:flex-none px-5 py-3 rounded-2xl text-sm font-bold transition">{{ __('messages.pdf_tab') }}</button>
        @endif
    </div>

    <div x-show="tab==='sections'" class="flex flex-col lg:flex-row gap-6">
        <nav class="lg:w-64 flex-shrink-0">
            <div class="card p-4 lg:sticky lg:top-20">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">{{ __('messages.table_of_contents') }}</p>
                <ul class="space-y-1 max-h-48 lg:max-h-[70vh] overflow-y-auto">
                    @foreach($prospectus->sections as $section)
                        @if($viewMode === 'simple' && !in_array($section->section_key, ['dosage', 'adverse_effects', 'warnings', 'contraindications', 'indications']))
                            @continue
                        @endif
                        @if(trim($section->content ?? '') !== '')
                            <li>
                                <a href="#{{ $section->section_key }}" class="block py-2.5 px-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-brand/10 hover:text-brand transition">
                                    {{ __('sections.' . $section->section_key) }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </nav>

        <article class="flex-1 space-y-4 min-w-0">
            @foreach($prospectus->sections as $section)
                @if($viewMode === 'simple' && !in_array($section->section_key, ['dosage', 'adverse_effects', 'warnings', 'contraindications', 'indications']))
                    @continue
                @endif
                @if(trim($section->content ?? '') === '') @continue @endif
                <section id="{{ $section->section_key }}" class="card p-6 scroll-mt-28">
                    <h2 class="text-lg font-bold text-brand mb-3 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center text-sm">§</span>
                        {{ __('sections.' . $section->section_key) }}
                    </h2>
                    <div class="text-slate-700 leading-relaxed whitespace-pre-wrap text-[15px]">{{ $section->content }}</div>
                </section>
            @endforeach
        </article>
    </div>

    @if($prospectus->pdf_path)
        <div x-show="tab==='pdf'" x-cloak class="card p-4 overflow-hidden">
            <iframe src="{{ route('drugs.pdf', $drug) }}" class="w-full h-[65vh] md:h-[75vh] rounded-xl border-0"></iframe>
        </div>
    @endif

    @auth
        @include('partials.note-form', ['drug' => $drug, 'note' => $note])
    @endauth
</div>
@endsection
