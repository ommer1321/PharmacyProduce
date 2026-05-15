<a href="{{ route('drugs.show', $drug) }}" class="card card-hover block p-5 group">
    <div class="flex items-start justify-between gap-3 mb-3">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand/15 to-brand/5 flex items-center justify-center flex-shrink-0 group-hover:from-brand/25 transition">
            <svg class="w-6 h-6 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
        </div>
        @include('partials.prescription-badge', ['drug' => $drug])
    </div>
    <h3 class="font-bold text-slate-900 text-base leading-snug group-hover:text-brand transition line-clamp-2">{{ $drug->trade_name }}</h3>
    @if($drug->ingredients->isNotEmpty())
        <p class="text-sm text-slate-500 mt-2 line-clamp-2">{{ $drug->ingredients->pluck('name')->join(', ') }}</p>
    @endif
    <p class="text-xs text-slate-400 mt-3 font-medium">{{ __('drugs.form_' . $drug->pharmaceutical_form) }}</p>
</a>
