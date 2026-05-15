@extends('layouts.app')

@section('title', __('reminders.title'))

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6 md:py-10" x-data="{ showForm: {{ request('drug_id') ? 'true' : 'false' }} }">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <h1 class="page-title">{{ __('reminders.title') }}</h1>
        <button type="button" @click="showForm = !showForm" class="btn btn-primary btn-sm">
            <span x-text="showForm ? '{{ __('drugs.cancel') }}' : '{{ __('reminders.add') }}'"></span>
        </button>
    </div>

    <div class="card p-5 mb-6 bg-amber-50 border-amber-200/80">
        <p class="text-sm text-amber-900 mb-3 leading-relaxed">{{ __('reminders.notifications_hint') }}</p>
        <button type="button" id="enable-notifications" class="btn btn-outline btn-sm border-amber-400 text-amber-800">{{ __('reminders.enable_notifications') }}</button>
    </div>

    <div x-show="showForm" x-cloak class="card p-6 mb-8">
        <form method="POST" action="{{ route('account.reminders.store') }}">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('reminders.drug') }}</label>
                    <select name="drug_id" class="select w-full">
                        <option value="">{{ __('reminders.select_drug') }}</option>
                        @foreach($drugs as $d)
                            <option value="{{ $d->id }}" @selected(request('drug_id') == $d->id)>{{ $d->trade_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('reminders.label') }}</label>
                    <input type="text" name="label" class="input">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('reminders.dose') }}</label>
                    <input type="text" name="dose" placeholder="1 tablet" class="input">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('reminders.time') }}</label>
                    <input type="time" name="remind_at" required value="08:00" class="input">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">{{ __('reminders.days') }}</label>
                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                        @foreach([1=>'mon',2=>'tue',3=>'wed',4=>'thu',5=>'fri',6=>'sat',7=>'sun'] as $num => $key)
                            <label class="flex flex-col items-center gap-1 p-2 border-2 border-slate-200 rounded-xl cursor-pointer hover:border-brand has-[:checked]:border-brand has-[:checked]:bg-brand/5">
                                <input type="checkbox" name="days_of_week[]" value="{{ $num }}" checked class="sr-only peer">
                                <span class="text-xs font-bold text-slate-600">{{ __('reminders.' . $key) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <label class="flex items-center gap-3 font-medium text-slate-700">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 rounded text-brand">
                    {{ __('reminders.active') }}
                </label>
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-6">{{ __('drugs.save') }}</button>
        </form>
    </div>

    <ul class="space-y-3">
        @forelse($reminders as $reminder)
            <li class="card p-5 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 {{ !$reminder->is_active ? 'opacity-60' : '' }}">
                <div class="flex items-start gap-4">
                    <span class="w-12 h-12 rounded-2xl bg-brand/10 flex items-center justify-center text-brand font-bold text-lg flex-shrink-0">⏰</span>
                    <div>
                        <p class="font-bold text-slate-900">{{ $reminder->displayName() }}</p>
                        @if($reminder->dose)<p class="text-sm text-slate-500 mt-0.5">{{ $reminder->dose }}</p>@endif
                        <p class="text-sm text-brand font-semibold mt-1">
                            {{ substr((string) $reminder->remind_at, 0, 5) }}
                            @php $dayKeys = ['','mon','tue','wed','thu','fri','sat','sun']; @endphp
                            · @foreach($reminder->days_of_week as $d){{ __('reminders.' . $dayKeys[$d]) }}@if(!$loop->last), @endif @endforeach
                        </p>
                    </div>
                </div>
                <div class="flex gap-2 sm:flex-shrink-0">
                    <form method="POST" action="{{ route('account.reminders.toggle', $reminder) }}">@csrf
                        <button type="submit" class="btn btn-outline btn-sm">{{ $reminder->is_active ? __('reminders.inactive') : __('reminders.active') }}</button>
                    </form>
                    <form method="POST" action="{{ route('account.reminders.destroy', $reminder) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm border-2 border-red-200 text-red-600">{{ __('reminders.delete') }}</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="card p-12 text-center text-slate-500">{{ __('reminders.empty') }}</li>
        @endforelse
    </ul>
</div>

@push('scripts')
<script>
document.getElementById('enable-notifications')?.addEventListener('click', () => Notification.requestPermission());
function checkReminders() {
    if (!('Notification' in window) || Notification.permission !== 'granted') return;
    fetch('{{ route('account.reminders.feed') }}', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(r => r.json()).then(reminders => {
            const now = new Date(); const day = now.getDay() === 0 ? 7 : now.getDay();
            const hm = String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0');
            reminders.forEach(r => {
                if (!r.days.includes(day) || r.time !== hm) return;
                const key = 'rx-reminder-' + r.id + '-' + now.toDateString() + '-' + hm;
                if (sessionStorage.getItem(key)) return;
                sessionStorage.setItem(key, '1');
                new Notification(@json(__('reminders.notification_title')), { body: r.name + (r.dose ? ' — ' + r.dose : '') });
            });
        });
}
setInterval(checkReminders, 30000); checkReminders();
</script>
@endpush
@endsection
