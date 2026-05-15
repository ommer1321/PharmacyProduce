<div class="inline-flex items-center gap-0.5 p-1 bg-slate-100 rounded-xl">
    @foreach(config('app.available_locales') as $loc)
        <a href="{{ request()->fullUrlWithQuery(['lang' => $loc]) }}"
           class="min-w-[2.25rem] h-8 flex items-center justify-center rounded-lg text-xs font-bold transition {{ app()->getLocale() === $loc ? 'bg-white text-brand shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
            {{ strtoupper($loc) }}
        </a>
    @endforeach
</div>
