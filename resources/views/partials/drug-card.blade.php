<a href="{{ route('drugs.show', $drug) }}"
   class="block bg-white rounded-xl border border-slate-200 p-5 hover:border-brand hover:shadow-md transition">
    <div class="flex items-start justify-between gap-2 mb-1">
        <h3 class="font-semibold text-brand">{{ $drug->trade_name }}</h3>
        @include('partials.prescription-badge', ['drug' => $drug])
    </div>
    @if($drug->ingredients->isNotEmpty())
        <p class="text-sm text-slate-500 mt-1">
            {{ $drug->ingredients->pluck('name')->join(', ') }}
        </p>
    @endif
    <p class="text-xs text-slate-400 mt-2">
        {{ __('drugs.form_' . $drug->pharmaceutical_form) }}
        @if($drug->barcode) · {{ $drug->barcode }} @endif
    </p>
</a>
