<div class="mt-6 card p-6">
    <h3 class="font-bold text-slate-900 mb-4">{{ __('messages.personal_note') }}</h3>
    <form method="POST" action="{{ route('account.note.save', $drug) }}">
        @csrf
        <textarea name="body" rows="3" placeholder="{{ __('messages.note_placeholder') }}"
                  class="input resize-none text-sm mb-3">{{ old('body', $note->body ?? '') }}</textarea>
        <button type="submit" class="btn btn-primary btn-sm">{{ __('drugs.save') }}</button>
    </form>
</div>
