@extends('layouts.app')

@section('title', $drug->trade_name)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl border border-slate-200 p-6 md:p-8">
        <div class="flex flex-wrap items-center gap-3 mb-2">
            <h1 class="text-2xl font-bold text-brand">{{ $drug->trade_name }}</h1>
            @include('partials.prescription-badge', ['drug' => $drug])
        </div>

        @if($drug->ingredients->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($drug->ingredients as $ing)
                    <span class="bg-slate-100 text-slate-700 text-sm px-3 py-1 rounded-full">{{ $ing->name }}</span>
                @endforeach
            </div>
        @endif

        <dl class="grid sm:grid-cols-2 gap-3 text-sm mb-6">
            <div><dt class="text-slate-500">{{ __('prescription.type') }}</dt><dd class="font-medium">{{ __('prescription.' . $drug->prescription_type) }}</dd></div>
            <div><dt class="text-slate-500">{{ __('drugs.pharmaceutical_form') }}</dt><dd class="font-medium">{{ __('drugs.form_' . $drug->pharmaceutical_form) }}</dd></div>
            @if($drug->barcode)<div><dt class="text-slate-500">{{ __('drugs.barcode') }}</dt><dd class="font-medium font-mono">{{ $drug->barcode }}</dd></div>@endif
            @if($drug->manufacturer)<div><dt class="text-slate-500">{{ __('drugs.manufacturer') }}</dt><dd class="font-medium">{{ $drug->manufacturer }}</dd></div>@endif
            @if($drug->license_number)<div><dt class="text-slate-500">{{ __('drugs.license_number') }}</dt><dd class="font-medium">{{ $drug->license_number }}</dd></div>@endif
        </dl>

        <div class="flex flex-wrap gap-3">
            @if($prospectus)
                <a href="{{ route('drugs.prospectus', $drug) }}" class="bg-brand text-white px-5 py-2.5 rounded-lg hover:bg-brand-dark">
                    {{ __('drugs.view_prospectus') }}
                </a>
            @endif
            @auth
                <form method="POST" action="{{ route('account.favorite.toggle', $drug) }}">@csrf
                    <button type="submit" class="border border-brand text-brand px-5 py-2.5 rounded-lg hover:bg-brand/5">
                        {{ $isFavorite ? '★' : '☆' }} {{ __('nav.favorites') }}
                    </button>
                </form>
                <a href="{{ route('account.reminders.index', ['drug_id' => $drug->id]) }}" class="border border-amber-500 text-amber-700 px-5 py-2.5 rounded-lg hover:bg-amber-50">
                    ⏰ {{ __('reminders.from_drug_page') }}
                </a>
            @endauth
        </div>
    </div>

    @auth
        @include('partials.note-form', ['drug' => $drug, 'note' => $note])
    @endauth
</div>
@endsection
