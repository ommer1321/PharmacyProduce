@extends('layouts.app')

@section('title', __('nav.history'))

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6 md:py-10">
    <h1 class="page-title mb-6">{{ __('nav.history') }}</h1>
    <ul class="card divide-y divide-slate-100 overflow-hidden">
        @forelse($histories as $h)
            <li>
                <a href="{{ route('search', ['q' => $h->query]) }}" class="flex justify-between items-center p-4 hover:bg-brand/5 transition group">
                    <span class="font-semibold text-slate-800 group-hover:text-brand">{{ $h->query }}</span>
                    <span class="text-xs text-slate-400 font-medium">{{ $h->created_at->diffForHumans() }}</span>
                </a>
            </li>
        @empty
            <li class="p-10 text-center text-slate-500">{{ __('messages.no_history') }}</li>
        @endforelse
    </ul>
</div>
@endsection
