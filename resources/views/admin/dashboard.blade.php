@extends('layouts.admin')

@section('title', __('nav.dashboard'))

@section('content')
<h1 class="text-2xl font-bold mb-8">{{ __('nav.dashboard') }}</h1>

<div class="grid md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl border p-6">
        <p class="text-sm text-slate-500">{{ __('messages.total_drugs') }}</p>
        <p class="text-3xl font-bold text-brand">{{ $stats['drugs'] }}</p>
    </div>
    <div class="bg-white rounded-xl border p-6">
        <p class="text-sm text-slate-500">{{ __('messages.draft_prospectuses') }}</p>
        <p class="text-3xl font-bold text-amber-600">{{ $stats['draft'] }}</p>
    </div>
    <div class="bg-white rounded-xl border p-6">
        <p class="text-sm text-slate-500">{{ __('messages.published_prospectuses') }}</p>
        <p class="text-3xl font-bold text-emerald-600">{{ $stats['published'] }}</p>
    </div>
</div>

<div class="bg-white rounded-xl border">
    <div class="p-4 border-b font-semibold">{{ __('messages.recent_drugs') }}</div>
    <ul class="divide-y">
        @foreach($recentDrugs as $drug)
            <li class="p-4 flex justify-between items-center">
                <span>{{ $drug->trade_name }}</span>
                <a href="{{ route('admin.drugs.edit', $drug) }}" class="text-sm text-brand">{{ __('drugs.edit_drug') }}</a>
            </li>
        @endforeach
    </ul>
</div>
@endsection
