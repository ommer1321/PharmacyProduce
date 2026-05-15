@extends('layouts.admin')

@section('title', $drug->exists ? __('drugs.edit_drug') : __('drugs.add_drug'))

@section('content')
<h1 class="text-2xl font-bold mb-6">{{ $drug->exists ? __('drugs.edit_drug') : __('drugs.add_drug') }}</h1>

<form method="POST" action="{{ $drug->exists ? route('admin.drugs.update', $drug) : route('admin.drugs.store') }}" class="max-w-2xl space-y-4 bg-white rounded-xl border p-6">
    @csrf
    @if($drug->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium mb-1">{{ __('drugs.trade_name') }} *</label>
        <input type="text" name="trade_name" value="{{ old('trade_name', $drug->trade_name) }}" required class="w-full border rounded-lg px-4 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('drugs.active_ingredients') }}</label>
        <input type="text" name="ingredients" value="{{ old('ingredients', $drug->exists ? $drug->ingredients->pluck('name')->join(', ') : '') }}" class="w-full border rounded-lg px-4 py-2" placeholder="{{ __('drugs.ingredients_hint') }}">
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">{{ __('drugs.barcode') }}</label>
            <input type="text" name="barcode" value="{{ old('barcode', $drug->barcode) }}" class="w-full border rounded-lg px-4 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">{{ __('drugs.license_number') }}</label>
            <input type="text" name="license_number" value="{{ old('license_number', $drug->license_number) }}" class="w-full border rounded-lg px-4 py-2">
        </div>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">{{ __('drugs.pharmaceutical_form') }}</label>
            <select name="pharmaceutical_form" class="w-full border rounded-lg px-4 py-2">
                @foreach(['tablet','syrup','capsule','injection','other'] as $form)
                    <option value="{{ $form }}" @selected(old('pharmaceutical_form', $drug->pharmaceutical_form ?? 'tablet') === $form)>{{ __('drugs.form_' . $form) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">{{ __('drugs.manufacturer') }}</label>
            <input type="text" name="manufacturer" value="{{ old('manufacturer', $drug->manufacturer) }}" class="w-full border rounded-lg px-4 py-2">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">{{ __('prescription.type') }}</label>
        <select name="prescription_type" class="w-full border rounded-lg px-4 py-2">
            @foreach(config('drugs.prescription_types') as $type)
                <option value="{{ $type }}" @selected(old('prescription_type', $drug->prescription_type ?? 'otc') === $type)>
                    {{ __('prescription.' . $type) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-brand text-white px-5 py-2 rounded-lg">{{ __('drugs.save') }}</button>
        <a href="{{ route('admin.drugs.index') }}" class="border px-5 py-2 rounded-lg text-slate-600">{{ __('drugs.cancel') }}</a>
    </div>
</form>

@if($drug->exists)
    <div class="mt-8">
        <h2 class="font-semibold mb-3">{{ __('drugs.prospectus') }}</h2>
        <div class="flex gap-2">
            @foreach(config('app.available_locales') as $loc)
                <a href="{{ route('admin.prospectus.edit', [$drug, $loc]) }}" class="bg-slate-100 px-4 py-2 rounded-lg text-sm uppercase hover:bg-brand hover:text-white">{{ $loc }}</a>
            @endforeach
        </div>
    </div>
@endif
@endsection
