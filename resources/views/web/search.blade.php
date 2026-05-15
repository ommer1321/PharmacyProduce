@extends('layouts.app')

@section('title', __('nav.search'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 md:py-10" id="scan">
    <h1 class="page-title mb-6">{{ __('nav.search') }}</h1>

    <div class="card p-4 md:p-5 mb-6">
        <form action="{{ route('search') }}" method="GET" class="space-y-3">
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" name="q" value="{{ $query }}" placeholder="{{ __('drugs.search_placeholder') }}" class="input pl-12">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <button type="submit" class="btn btn-primary">{{ __('nav.search') }}</button>
                @include('partials.barcode-scanner')
            </div>
        </form>
    </div>

    <div class="card p-4 mb-6">
        <form action="{{ route('search') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
            @if($query)<input type="hidden" name="q" value="{{ $query }}">@endif
            <span class="text-sm font-semibold text-slate-600">{{ __('prescription.type') }}</span>
            <select name="prescription_type" onchange="this.form.submit()" class="select flex-1">
                <option value="">{{ __('prescription.filter_all') }}</option>
                @foreach(config('drugs.prescription_types') as $type)
                    <option value="{{ $type }}" @selected(($prescriptionType ?? '') === $type)>{{ __('prescription.' . $type) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($query || ($prescriptionType ?? ''))
        <p class="text-slate-600 mb-5 font-medium">
            @if(method_exists($drugs, 'total'))<span class="text-brand font-bold">{{ $drugs->total() }}</span>@endif
            {{ __('nav.search') }}@if($query): <strong class="text-slate-800">{{ $query }}</strong>@endif
        </p>
    @endif

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($drugs as $drug)
            @include('partials.drug-card', ['drug' => $drug])
        @empty
            @if($query || ($prescriptionType ?? ''))
                <div class="col-span-full card p-10 text-center text-slate-500">{{ __('drugs.no_results') }}</div>
            @endif
        @endforelse
    </div>

    @if(method_exists($drugs, 'links') && ($query || ($prescriptionType ?? '')))
        <div class="mt-8 flex justify-center">{{ $drugs->links() }}</div>
    @endif
</div>
@endsection
