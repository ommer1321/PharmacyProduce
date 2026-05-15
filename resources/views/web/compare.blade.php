@extends('layouts.app')

@section('title', __('drugs.compare_title'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">{{ __('drugs.compare_title') }}</h1>

    <form method="GET" action="{{ route('compare') }}" class="bg-white rounded-xl border p-6 mb-8">
        <p class="text-sm text-slate-600 mb-4">{{ __('drugs.compare_select') }}</p>
        <div class="grid md:grid-cols-3 gap-4 mb-4">
            @for($i = 0; $i < 3; $i++)
                <select name="drugs[]" class="border rounded-lg px-3 py-2 w-full">
                    <option value="">—</option>
                    @foreach($allDrugs as $d)
                        <option value="{{ $d->slug }}" {{ ($slugs[$i] ?? '') === $d->slug ? 'selected' : '' }}>{{ $d->trade_name }}</option>
                    @endforeach
                </select>
            @endfor
        </div>
        <button type="submit" class="bg-brand text-white px-5 py-2 rounded-lg">{{ __('drugs.compare_title') }}</button>
    </form>

    @if($drugs->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full bg-white rounded-xl border text-sm">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-3 text-left">{{ __('drugs.trade_name') }}</th>
                        @foreach($drugs as $drug)
                            <th class="p-3 text-left">{{ $drug->trade_name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t">
                        <td class="p-3 font-medium text-slate-500">{{ __('drugs.active_ingredients') }}</td>
                        @foreach($drugs as $drug)
                            <td class="p-3">{{ $drug->ingredients->pluck('name')->join(', ') ?: '—' }}</td>
                        @endforeach
                    </tr>
                    @foreach($sectionKeys as $key)
                        <tr class="border-t">
                            <td class="p-3 font-medium text-slate-500">{{ __('sections.' . $key) }}</td>
                            @foreach($drugs as $drug)
                                @php
                                    $p = $drug->prospectuses->where('locale', $locale)->where('status', 'published')->first();
                                    $content = $p?->sections->firstWhere('section_key', $key)?->content;
                                @endphp
                                <td class="p-3 align-top whitespace-pre-wrap">{{ \Illuminate\Support\Str::limit($content ?? '—', 200) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
