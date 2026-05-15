<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use App\Models\UserNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DrugController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->get('q', ''));
        $prescriptionType = $request->get('prescription_type');
        $form = $request->get('form');
        $sort = $request->get('sort', 'name_asc');

        $drugsQuery = Drug::with('ingredients')
            ->when($query, function ($q) use ($query) {
                $q->where(function ($inner) use ($query) {
                    $inner->where('trade_name', 'like', "%{$query}%")
                        ->orWhere('barcode', 'like', "%{$query}%")
                        ->orWhere('manufacturer', 'like', "%{$query}%")
                        ->orWhereHas('ingredients', fn ($iq) => $iq->where('name', 'like', "%{$query}%"));
                });
            })
            ->when($prescriptionType, fn ($q) => $q->where('prescription_type', $prescriptionType))
            ->when($form, fn ($q) => $q->where('pharmaceutical_form', $form));

        match ($sort) {
            'name_desc' => $drugsQuery->orderByDesc('trade_name'),
            'newest' => $drugsQuery->latest(),
            default => $drugsQuery->orderBy('trade_name'),
        };

        $drugs = $drugsQuery->paginate(15)->withQueryString();
        $totalCount = Drug::count();

        return view('web.drugs.index', compact(
            'drugs',
            'query',
            'prescriptionType',
            'form',
            'sort',
            'totalCount'
        ));
    }

    public function show(Drug $drug)
    {
        $drug->load('ingredients');
        $prospectus = $drug->prospectusForLocale();

        if ($prospectus) {
            $prospectus->load('sections');
        }

        $isFavorite = auth()->check()
            && auth()->user()->favorites()->where('drug_id', $drug->id)->exists();

        $note = auth()->check()
            ? UserNote::where('user_id', auth()->id())->where('drug_id', $drug->id)->first()
            : null;

        return view('web.drugs.show', compact('drug', 'prospectus', 'isFavorite', 'note'));
    }

    public function prospectus(Drug $drug, Request $request)
    {
        $drug->load('ingredients');
        $prospectus = $drug->prospectusForLocale();

        if (! $prospectus) {
            return redirect()->route('drugs.show', $drug)
                ->with('error', __('drugs.no_results'));
        }

        $prospectus->load('sections');
        $viewMode = $request->get('view', 'professional');

        $isFavorite = auth()->check()
            && auth()->user()->favorites()->where('drug_id', $drug->id)->exists();

        $note = auth()->check()
            ? UserNote::where('user_id', auth()->id())->where('drug_id', $drug->id)->first()
            : null;

        return view('web.drugs.prospectus', compact('drug', 'prospectus', 'viewMode', 'isFavorite', 'note'));
    }

    public function pdf(Drug $drug)
    {
        $prospectus = $drug->prospectusForLocale();

        if (! $prospectus?->pdf_path || ! Storage::disk('public')->exists($prospectus->pdf_path)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($prospectus->pdf_path));
    }
}
