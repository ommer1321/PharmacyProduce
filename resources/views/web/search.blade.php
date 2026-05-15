@extends('layouts.app')

@section('title', __('nav.search'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
  <form action="{{ route('search') }}" method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="search" name="q" value="{{ $query }}"
           placeholder="{{ __('drugs.search_placeholder') }}"
           class="flex-1 min-w-[200px] rounded-lg border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-brand focus:border-brand">
    <button type="submit" class="bg-brand text-white px-6 py-3 rounded-lg hover:bg-brand-dark">{{ __('nav.search') }}</button>
    @include('partials.barcode-scanner')
  </form>

  <form action="{{ route('search') }}" method="GET" class="mb-6 flex flex-wrap items-center gap-2">
    @if($query)<input type="hidden" name="q" value="{{ $query }}">@endif
    <span class="text-sm text-slate-500">{{ __('prescription.type') }}:</span>
    <select name="prescription_type" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm">
      <option value="">{{ __('prescription.filter_all') }}</option>
      @foreach(config('drugs.prescription_types') as $type)
        <option value="{{ $type }}" @selected(($prescriptionType ?? '') === $type)>{{ __('prescription.' . $type) }}</option>
      @endforeach
    </select>
  </form>

  @if($query || ($prescriptionType ?? ''))
    <p class="text-slate-600 mb-4">
      @if(method_exists($drugs, 'total')){{ $drugs->total() }}@endif {{ __('nav.search') }}
      @if($query): <strong>{{ $query }}</strong>@endif
    </p>
  @endif

  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($drugs as $drug)
      @include('partials.drug-card', ['drug' => $drug])
    @empty
      @if($query || ($prescriptionType ?? ''))
        <p class="text-slate-500 col-span-full">{{ __('drugs.no_results') }}</p>
      @endif
    @endforelse
  </div>

  @if(method_exists($drugs, 'links') && ($query || ($prescriptionType ?? '')))
    <div class="mt-8">{{ $drugs->links() }}</div>
  @endif
</div>
@endsection
