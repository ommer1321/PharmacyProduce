<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use App\Models\SearchHistory;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->get('q', ''));
        $prescriptionType = $request->get('prescription_type');

        $drugs = collect();

        if ($query !== '' || $prescriptionType) {
            if ($query !== '') {
                $this->recordSearch($request, $query);
            }

            $drugs = Drug::with('ingredients')
                ->when($query, function ($q) use ($query) {
                    $q->where(function ($inner) use ($query) {
                        $inner->where('trade_name', 'like', "%{$query}%")
                            ->orWhere('barcode', 'like', "%{$query}%")
                            ->orWhere('license_number', 'like', "%{$query}%")
                            ->orWhereHas('ingredients', fn ($iq) => $iq->where('name', 'like', "%{$query}%"));
                    });
                })
                ->when($prescriptionType, fn ($q) => $q->where('prescription_type', $prescriptionType))
                ->latest()
                ->paginate(12)
                ->withQueryString();
        }

        return view('web.search', compact('query', 'drugs', 'prescriptionType'));
    }

    public function barcode(Request $request)
    {
        $raw = trim($request->get('code', ''));
        $digits = preg_replace('/\D/', '', $raw);

        if ($digits === '' && $raw === '') {
            return redirect()->route('search')->with('error', __('barcode.empty'));
        }

        $this->recordSearch($request, $raw);

        $drug = Drug::query()
            ->when($digits !== '', function ($q) use ($digits, $raw) {
                $q->where('barcode', $digits)
                    ->orWhere('barcode', $raw);
            }, fn ($q) => $q->where('barcode', $raw))
            ->first();

        if ($drug) {
            return redirect()->route('drugs.show', $drug)
                ->with('success', __('barcode.found'));
        }

        return redirect()->route('search', ['q' => $digits ?: $raw])
            ->with('error', __('barcode.not_found'));
    }

    protected function recordSearch(Request $request, string $query): void
    {
        SearchHistory::create([
            'user_id' => $request->user()?->id,
            'query' => $query,
            'session_id' => $request->session()->getId(),
        ]);
    }
}
