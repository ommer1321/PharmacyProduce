<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class DrugController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->get('q', ''));

        $drugs = Drug::with('ingredients')
            ->when($query, fn ($q) => $q->where('trade_name', 'like', "%{$query}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.drugs.index', compact('drugs', 'query'));
    }

    public function create()
    {
        return view('admin.drugs.form', ['drug' => new Drug]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateDrug($request);

        $drug = Drug::create($validated);
        $drug->ingredients()->sync(Ingredient::syncFromString($request->input('ingredients', '')));

        return redirect()->route('admin.drugs.index')->with('success', __('messages.created'));
    }

    public function edit(Drug $drug)
    {
        $drug->load('ingredients', 'prospectuses');

        return view('admin.drugs.form', compact('drug'));
    }

    public function update(Request $request, Drug $drug)
    {
        $validated = $this->validateDrug($request);

        $drug->update($validated);
        $drug->ingredients()->sync(Ingredient::syncFromString($request->input('ingredients', '')));

        return redirect()->route('admin.drugs.index')->with('success', __('messages.saved'));
    }

    public function destroy(Drug $drug)
    {
        $drug->delete();

        return redirect()->route('admin.drugs.index')->with('success', __('messages.deleted'));
    }

    protected function validateDrug(Request $request): array
    {
        return $request->validate([
            'trade_name' => ['required', 'string', 'max:255'],
            'barcode' => ['nullable', 'string', 'max:64'],
            'license_number' => ['nullable', 'string', 'max:64'],
            'pharmaceutical_form' => ['required', 'in:tablet,syrup,capsule,injection,other'],
            'prescription_type' => ['required', 'in:'.implode(',', config('drugs.prescription_types'))],
            'manufacturer' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
