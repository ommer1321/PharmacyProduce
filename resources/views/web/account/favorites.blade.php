@extends('layouts.app')

@section('title', __('nav.favorites'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">{{ __('nav.favorites') }}</h1>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($drugs as $drug)
            @include('partials.drug-card', ['drug' => $drug])
        @empty
            <p class="text-slate-500">{{ __('messages.no_favorites') }}</p>
        @endforelse
    </div>
</div>
@endsection
