@extends('layouts.app')

@section('title', __('nav.favorites'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 md:py-10">
    <h1 class="page-title mb-6">{{ __('nav.favorites') }}</h1>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($drugs as $drug)
            @include('partials.drug-card', ['drug' => $drug])
        @empty
            <div class="col-span-full card p-12 text-center">
                <p class="text-slate-500 mb-4">{{ __('messages.no_favorites') }}</p>
                <a href="{{ route('search') }}" class="btn btn-primary">{{ __('nav.search') }}</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
