@extends('layouts.app')

@section('title', __('drugs.compare_title'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 md:py-10">
    <h1 class="page-title mb-6">{{ __('drugs.compare_title') }}</h1>

    <form method="GET" action="{{ route('compare') }}" class="card p-6 mb-8"
          x-data="{
              slots: @js($formSlots),
              add() { this.slots.push('') },
              remove(i) { if (this.slots.length > 2) this.slots.splice(i, 1) },
              canRemove() { return this.slots.length > 2 }
          }">
        <p class="text-sm text-slate-600 mb-4 font-medium">{{ __('drugs.compare_select') }}</p>

        <div class="space-y-3 mb-5">
            <template x-for="(slug, index) in slots" :key="index">
                <div class="flex gap-2 items-center">
                    <span class="w-8 h-8 flex-shrink-0 rounded-xl bg-brand/10 text-brand text-sm font-bold flex items-center justify-center" x-text="index + 1"></span>
                    <select :name="'drugs[]'" class="select flex-1" x-model="slots[index]">
                        <option value="">— {{ __('reminders.select_drug') }} —</option>
                        @foreach($allDrugs as $d)
                            <option value="{{ $d->slug }}">{{ $d->trade_name }}</option>
                        @endforeach
                    </select>
                    <button type="button"
                            x-show="canRemove()"
                            @click="remove(index)"
                            class="flex-shrink-0 w-11 h-11 flex items-center justify-center rounded-xl border-2 border-red-200 text-red-600 hover:bg-red-50 transition"
                            :title="@js(__('drugs.compare_remove'))">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </template>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <button type="button" @click="add()" class="btn btn-outline flex-1 sm:flex-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                {{ __('drugs.compare_add') }}
            </button>
            <button type="submit" class="btn btn-primary flex-1">{{ __('drugs.compare_title') }}</button>
        </div>
    </form>

    @if($drugs->count() >= 2)
        <p class="text-sm font-semibold text-slate-600 mb-4">
            <span class="text-brand">{{ $drugs->count() }}</span> {{ __('drugs.compare_title') }}
        </p>
        <div class="overflow-x-auto -mx-4 px-4 pb-2">
            <table class="w-full card text-sm" style="min-width: {{ max(600, $drugs->count() * 220) }}px">
                <thead>
                    <tr class="bg-brand/5 border-b border-slate-100">
                        <th class="p-4 text-left font-bold text-slate-600 sticky left-0 bg-brand/5 z-10 min-w-[140px]"></th>
                        @foreach($drugs as $drug)
                            <th class="p-4 text-left font-bold text-brand min-w-[200px]">
                                <a href="{{ route('drugs.show', $drug) }}" class="hover:underline">{{ $drug->trade_name }}</a>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-slate-50">
                        <td class="p-4 font-semibold text-slate-500 sticky left-0 bg-white z-10">{{ __('prescription.type') }}</td>
                        @foreach($drugs as $drug)
                            <td class="p-4">@include('partials.prescription-badge', ['drug' => $drug])</td>
                        @endforeach
                    </tr>
                    <tr class="border-b border-slate-50">
                        <td class="p-4 font-semibold text-slate-500 sticky left-0 bg-white z-10">{{ __('drugs.active_ingredients') }}</td>
                        @foreach($drugs as $drug)
                            <td class="p-4">{{ $drug->ingredients->pluck('name')->join(', ') ?: '—' }}</td>
                        @endforeach
                    </tr>
                    @foreach($sectionKeys as $key)
                        <tr class="border-b border-slate-50">
                            <td class="p-4 font-semibold text-slate-500 align-top sticky left-0 bg-white z-10">{{ __('sections.' . $key) }}</td>
                            @foreach($drugs as $drug)
                                @php
                                    $p = $drug->prospectuses->where('locale', $locale)->where('status', 'published')->first();
                                    $content = $p?->sections->firstWhere('section_key', $key)?->content;
                                @endphp
                                <td class="p-4 align-top text-slate-700 leading-relaxed">{{ \Illuminate\Support\Str::limit($content ?? '—', 300) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @elseif($drugs->count() === 1)
        <div class="card p-6 text-center text-amber-800 bg-amber-50 border-amber-200">
            {{ __('drugs.compare_select') }}
        </div>
    @endif
</div>
@endsection
