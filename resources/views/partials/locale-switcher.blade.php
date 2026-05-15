<div class="flex items-center gap-1 text-xs font-semibold">
    <span class="text-slate-400 hidden md:inline">{{ __('nav.language') }}:</span>
    @foreach(config('app.available_locales') as $loc)
        <a href="{{ request()->fullUrlWithQuery(['lang' => $loc]) }}"
           class="px-2 py-1 rounded {{ app()->getLocale() === $loc ? 'bg-brand text-white' : 'text-slate-500 hover:bg-slate-100' }}">
            {{ strtoupper($loc) }}
        </a>
    @endforeach
</div>
