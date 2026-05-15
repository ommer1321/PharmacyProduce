@extends('layouts.app')

@section('title', __('nav.history'))

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">{{ __('nav.history') }}</h1>
    <ul class="bg-white rounded-xl border divide-y">
        @forelse($histories as $h)
            <li class="p-4 flex justify-between items-center">
                <a href="{{ route('search', ['q' => $h->query]) }}" class="text-brand hover:underline">{{ $h->query }}</a>
                <span class="text-xs text-slate-400">{{ $h->created_at->diffForHumans() }}</span>
            </li>
        @empty
            <li class="p-6 text-slate-500">{{ __('messages.no_history') }}</li>
        @endforelse
    </ul>
</div>
@endsection
