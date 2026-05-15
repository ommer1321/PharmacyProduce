@php
    $type = $drug->prescription_type ?? 'otc';
    $color = $drug->prescriptionColor();
    $short = __('prescription.' . $type . '_short');
@endphp
<span class="inline-flex items-center text-xs font-bold px-2.5 py-1 rounded-lg flex-shrink-0
    @if($color === 'emerald') bg-emerald-100 text-emerald-800
    @elseif($color === 'red') bg-red-100 text-red-800
    @elseif($color === 'orange') bg-orange-100 text-orange-800
    @elseif($color === 'purple') bg-purple-100 text-purple-800
    @elseif($color === 'gray') bg-gray-200 text-gray-800
    @else bg-slate-100 text-slate-700
    @endif"
    title="{{ __('prescription.' . $type) }}">
    {{ $short }}
</span>
