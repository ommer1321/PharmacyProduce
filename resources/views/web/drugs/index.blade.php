@extends('layouts.app')

@section('title', __('drugs.all_drugs'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 md:py-10">
    <div class="mb-6">
        <h1 class="page-title">{{ __('drugs.all_drugs') }}</h1>
        <p class="text-slate-600 mt-1">{{ __('drugs.all_drugs_subtitle') }}</p>
        <p class="text-sm text-brand font-semibold mt-2">{{ __('drugs.total_in_db', ['count' => $totalCount]) }}</p>
    </div>

    <div class="card p-4 md:p-5 mb-6 space-y-4">
        <form method="GET" action="{{ route('drugs.index') }}" class="space-y-4">
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" name="q" value="{{ $query }}" placeholder="{{ __('drugs.search_placeholder') }}" class="input pl-12">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase">{{ __('prescription.type') }}</label>
                    <select name="prescription_type" class="select w-full">
                        <option value="">{{ __('prescription.filter_all') }}</option>
                        @foreach(config('drugs.prescription_types') as $type)
                            <option value="{{ $type }}" @selected($prescriptionType === $type)>{{ __('prescription.' . $type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase">{{ __('drugs.pharmaceutical_form') }}</label>
                    <select name="form" class="select w-full">
                        <option value="">{{ __('drugs.filter_form_all') }}</option>
                        @foreach(['tablet','syrup','capsule','injection','other'] as $f)
                            <option value="{{ $f }}" @selected($form === $f)>{{ __('drugs.form_' . $f) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase">{{ __('drugs.sort_label') }}</label>
                    <select name="sort" class="select w-full">
                        <option value="name_asc" @selected($sort === 'name_asc')>{{ __('drugs.sort_name_asc') }}</option>
                        <option value="name_desc" @selected($sort === 'name_desc')>{{ __('drugs.sort_name_desc') }}</option>
                        <option value="newest" @selected($sort === 'newest')>{{ __('drugs.sort_newest') }}</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="submit" class="btn btn-primary flex-1 sm:flex-none">{{ __('nav.search') }}</button>
                @if($query || $prescriptionType || $form || $sort !== 'name_asc')
                    <a href="{{ route('drugs.index') }}" class="btn btn-outline flex-1 sm:flex-none">{{ __('drugs.cancel') }}</a>
                @endif
            </div>
        </form>
    </div>

    <p class="text-sm font-semibold text-slate-600 mb-4">
        {{ __('drugs.drugs_count', ['count' => $drugs->total()]) }}
    </p>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($drugs as $drug)
            @include('partials.drug-card', ['drug' => $drug])
        @empty
            <div class="col-span-full card p-12 text-center">
                <p class="text-slate-500 mb-4">{{ __('drugs.no_results') }}</p>
                <a href="{{ route('drugs.index') }}" class="btn btn-outline">{{ __('drugs.all_drugs') }}</a>
            </div>
        @endforelse
    </div>

    @if($drugs->hasPages())
        <div class="mt-8 flex justify-center">{{ $drugs->links() }}</div>
    @endif
</div>
@endsection
