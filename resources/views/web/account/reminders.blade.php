@extends('layouts.app')

@section('title', __('reminders.title'))

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8" x-data="{ showForm: {{ request('drug_id') ? 'true' : 'false' }} }">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <h1 class="text-2xl font-bold">{{ __('reminders.title') }}</h1>
        <button type="button" @click="showForm = !showForm" class="bg-brand text-white px-4 py-2 rounded-lg text-sm">
            <span x-text="showForm ? '{{ __('drugs.cancel') }}' : '{{ __('reminders.add') }}'"></span>
        </button>
    </div>

    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 text-sm text-amber-900">
        <p class="mb-2">{{ __('reminders.notifications_hint') }}</p>
        <button type="button" id="enable-notifications" class="text-brand font-semibold underline">{{ __('reminders.enable_notifications') }}</button>
    </div>

    <div x-show="showForm" x-cloak class="bg-white border rounded-xl p-6 mb-8">
        <form method="POST" action="{{ route('account.reminders.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('reminders.drug') }}</label>
                    <select name="drug_id" class="w-full border rounded-lg px-3 py-2">
                        <option value="">{{ __('reminders.select_drug') }}</option>
                        @foreach($drugs as $d)
                            <option value="{{ $d->id }}" @selected(request('drug_id') == $d->id)>{{ $d->trade_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('reminders.label') }}</label>
                    <input type="text" name="label" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('reminders.dose') }}</label>
                    <input type="text" name="dose" placeholder="1 tablet" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('reminders.time') }}</label>
                    <input type="time" name="remind_at" required value="08:00" class="border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">{{ __('reminders.days') }}</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach([1=>'mon',2=>'tue',3=>'wed',4=>'thu',5=>'fri',6=>'sat',7=>'sun'] as $num => $key)
                            <label class="flex items-center gap-1 text-sm border rounded-lg px-3 py-1.5 cursor-pointer hover:bg-slate-50">
                                <input type="checkbox" name="days_of_week[]" value="{{ $num }}" checked class="rounded">
                                {{ __('reminders.' . $key) }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked> {{ __('reminders.active') }}
                </label>
            </div>
            <button type="submit" class="mt-4 bg-brand text-white px-4 py-2 rounded-lg text-sm">{{ __('drugs.save') }}</button>
        </form>
    </div>

    <ul class="space-y-3">
        @forelse($reminders as $reminder)
            <li class="bg-white border rounded-xl p-4 flex flex-wrap justify-between items-center gap-3 {{ !$reminder->is_active ? 'opacity-60' : '' }}">
                <div>
                    <p class="font-semibold text-brand">{{ $reminder->displayName() }}</p>
                    @if($reminder->dose)<p class="text-sm text-slate-500">{{ $reminder->dose }}</p>@endif
                    <p class="text-sm text-slate-600 mt-1">
                        {{ substr((string) $reminder->remind_at, 0, 5) }}
                        ·
                        @php $dayKeys = ['','mon','tue','wed','thu','fri','sat','sun']; @endphp
                        @foreach($reminder->days_of_week as $d)
                            {{ __('reminders.' . $dayKeys[$d]) }}@if(!$loop->last), @endif
                        @endforeach
                    </p>
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('account.reminders.toggle', $reminder) }}">@csrf
                        <button type="submit" class="text-sm border px-3 py-1 rounded-lg">{{ $reminder->is_active ? __('reminders.inactive') : __('reminders.active') }}</button>
                    </form>
                    <form method="POST" action="{{ route('account.reminders.destroy', $reminder) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 border border-red-200 px-3 py-1 rounded-lg">{{ __('reminders.delete') }}</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="text-slate-500 py-8 text-center">{{ __('reminders.empty') }}</li>
        @endforelse
    </ul>
</div>

@push('scripts')
<script>
document.getElementById('enable-notifications')?.addEventListener('click', () => Notification.requestPermission());

function checkReminders() {
    if (!('Notification' in window) || Notification.permission !== 'granted') return;
    fetch('{{ route('account.reminders.feed') }}', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(reminders => {
            const now = new Date();
            const day = now.getDay() === 0 ? 7 : now.getDay();
            const hm = String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0');
            reminders.forEach(r => {
                if (!r.days.includes(day) || r.time !== hm) return;
                const key = 'rx-reminder-' + r.id + '-' + now.toDateString() + '-' + hm;
                if (sessionStorage.getItem(key)) return;
                sessionStorage.setItem(key, '1');
                new Notification(@json(__('reminders.notification_title')), {
                    body: r.name + (r.dose ? ' — ' + r.dose : '')
                });
            });
        });
}
setInterval(checkReminders, 30000);
checkReminders();
</script>
@endpush
@endsection
