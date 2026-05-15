@extends('layouts.admin')

@section('title', __('drugs.edit_prospectus') . ' — ' . strtoupper($locale))

@section('content')
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div>
        <a href="{{ route('admin.drugs.edit', $drug) }}" class="text-sm text-brand">← {{ $drug->trade_name }}</a>
        <h1 class="text-2xl font-bold">{{ __('drugs.edit_prospectus') }} ({{ strtoupper($locale) }})</h1>
    </div>
    <div class="flex gap-2">
        @foreach(config('app.available_locales') as $loc)
            <a href="{{ route('admin.prospectus.edit', [$drug, $loc]) }}"
               class="px-3 py-1 rounded text-sm {{ $locale === $loc ? 'bg-brand text-white' : 'bg-slate-200' }}">{{ strtoupper($loc) }}</a>
        @endforeach
    </div>
</div>

<form method="POST" action="{{ route('admin.prospectus.update', [$drug, $locale]) }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="bg-white rounded-xl border p-4 mb-6 flex flex-wrap gap-4 items-center">
        <div>
            <label class="block text-sm font-medium mb-1">{{ __('drugs.status') }}</label>
            <select name="status" class="border rounded-lg px-3 py-2">
                <option value="draft" @selected($prospectus->status === 'draft')>{{ __('drugs.draft') }}</option>
                <option value="published" @selected($prospectus->status === 'published')>{{ __('drugs.published') }}</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">{{ __('drugs.upload_pdf') }}</label>
            <input type="file" name="pdf" accept=".pdf" class="text-sm">
            @if($prospectus->pdf_path)
                <a href="{{ asset('storage/'.$prospectus->pdf_path) }}" target="_blank" class="text-xs text-brand block mt-1">{{ __('drugs.pdf') }}</a>
            @endif
        </div>
    </div>

    <div class="space-y-4">
        @foreach($sections as $section)
            <div class="bg-white rounded-xl border p-4">
                <label class="block font-semibold text-brand mb-2">{{ __('sections.' . $section->section_key) }}</label>
                <textarea name="sections[{{ $section->section_key }}]" rows="4"
                          class="w-full border rounded-lg px-4 py-2 text-sm">{{ old('sections.'.$section->section_key, $section->content) }}</textarea>
            </div>
        @endforeach
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="bg-brand text-white px-6 py-2.5 rounded-lg">{{ __('drugs.save') }}</button>
        <a href="{{ route('admin.drugs.index') }}" class="border px-6 py-2.5 rounded-lg">{{ __('drugs.cancel') }}</a>
    </div>
</form>
@endsection
