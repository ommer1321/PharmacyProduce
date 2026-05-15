<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use App\Models\Prospectus;
use App\Models\ProspectusSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProspectusController extends Controller
{
    public function edit(Drug $drug, string $locale)
    {
        if (! in_array($locale, config('app.available_locales'))) {
            abort(404);
        }

        $prospectus = Prospectus::firstOrCreate(
            ['drug_id' => $drug->id, 'locale' => $locale],
            ['status' => 'draft']
        );

        $sections = collect(config('prospectus.sections'))->map(function ($key, $index) use ($prospectus) {
            $section = $prospectus->sections()->firstOrCreate(
                ['section_key' => $key],
                ['sort_order' => $index, 'content' => '']
            );

            return $section;
        });

        return view('admin.prospectus.edit', compact('drug', 'prospectus', 'sections', 'locale'));
    }

    public function update(Request $request, Drug $drug, string $locale)
    {
        $prospectus = Prospectus::where('drug_id', $drug->id)->where('locale', $locale)->firstOrFail();

        $request->validate([
            'status' => ['required', 'in:draft,published'],
            'sections' => ['array'],
            'sections.*' => ['nullable', 'string'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $prospectus->status = $request->input('status');
        if ($prospectus->status === 'published' && ! $prospectus->published_at) {
            $prospectus->published_at = now();
        }
        $prospectus->save();

        foreach ($request->input('sections', []) as $key => $content) {
            ProspectusSection::where('prospectus_id', $prospectus->id)
                ->where('section_key', $key)
                ->update(['content' => $content]);
        }

        if ($request->hasFile('pdf')) {
            if ($prospectus->pdf_path) {
                Storage::disk('public')->delete($prospectus->pdf_path);
            }
            $path = $request->file('pdf')->store('prospectuses/'.$prospectus->id, 'public');
            $prospectus->update(['pdf_path' => $path]);
        }

        return redirect()
            ->route('admin.prospectus.edit', [$drug, $locale])
            ->with('success', __('messages.saved'));
    }
}
