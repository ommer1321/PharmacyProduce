<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use App\Models\MedicationReminder;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $reminders = auth()->user()
            ->medicationReminders()
            ->with('drug')
            ->orderBy('remind_at')
            ->get();

        $drugs = Drug::orderBy('trade_name')->get(['id', 'trade_name', 'slug']);

        return view('web.account.reminders', compact('reminders', 'drugs'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateReminder($request);

        auth()->user()->medicationReminders()->create($validated);

        return redirect()->route('account.reminders.index')
            ->with('success', __('reminders.created'));
    }

    public function update(Request $request, MedicationReminder $reminder)
    {
        $this->authorizeReminder($reminder);

        $reminder->update($this->validateReminder($request, $reminder));

        return redirect()->route('account.reminders.index')
            ->with('success', __('reminders.updated'));
    }

    public function destroy(MedicationReminder $reminder)
    {
        $this->authorizeReminder($reminder);
        $reminder->delete();

        return redirect()->route('account.reminders.index')
            ->with('success', __('reminders.deleted'));
    }

    public function toggle(MedicationReminder $reminder)
    {
        $this->authorizeReminder($reminder);
        $reminder->update(['is_active' => ! $reminder->is_active]);

        return back()->with('success', __('reminders.updated'));
    }

    public function feed()
    {
        $reminders = auth()->user()
            ->medicationReminders()
            ->where('is_active', true)
            ->with('drug')
            ->get()
            ->map(fn (MedicationReminder $r) => [
                'id' => $r->id,
                'name' => $r->displayName(),
                'dose' => $r->dose,
                'time' => substr((string) $r->remind_at, 0, 5),
                'days' => $r->days_of_week,
                'url' => $r->drug ? route('drugs.show', $r->drug) : null,
            ]);

        return response()->json($reminders);
    }

    protected function validateReminder(Request $request, ?MedicationReminder $reminder = null): array
    {
        $validated = $request->validate([
            'drug_id' => ['nullable', 'exists:drugs,id'],
            'label' => ['nullable', 'string', 'max:255', 'required_without:drug_id'],
            'dose' => ['nullable', 'string', 'max:255'],
            'remind_at' => ['required', 'date_format:H:i'],
            'days_of_week' => ['required', 'array', 'min:1'],
            'days_of_week.*' => ['integer', 'between:1,7'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (empty($validated['drug_id']) && empty($validated['label'])) {
            abort(422, __('reminders.drug_or_label_required'));
        }

        $validated['days_of_week'] = array_values(array_unique($validated['days_of_week']));
        $validated['is_active'] = $request->boolean('is_active', true);

        return $validated;
    }

    protected function authorizeReminder(MedicationReminder $reminder): void
    {
        if ($reminder->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
