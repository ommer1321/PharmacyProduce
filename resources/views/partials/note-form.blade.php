<div class="mt-6 bg-white rounded-xl border border-slate-200 p-6">
    <h3 class="font-semibold mb-3">{{ __('messages.personal_note') }}</h3>
    <form method="POST" action="{{ route('account.note.save', $drug) }}">
        @csrf
        <textarea name="body" rows="3" placeholder="{{ __('messages.note_placeholder') }}"
                  class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm">{{ old('body', $note->body ?? '') }}</textarea>
        <button type="submit" class="mt-3 bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">{{ __('drugs.save') }}</button>
    </form>
</div>
