<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index(Request $request)
    {
        $slugs = array_values(array_filter((array) $request->get('drugs', [])));

        $drugs = Drug::with(['ingredients', 'prospectuses.sections'])
            ->whereIn('slug', $slugs)
            ->get()
            ->sortBy(function ($drug) use ($slugs) {
                $pos = array_search($drug->slug, $slugs, true);

                return $pos === false ? PHP_INT_MAX : $pos;
            })
            ->values();

        $allDrugs = Drug::orderBy('trade_name')->get(['id', 'trade_name', 'slug']);

        $formSlots = $slugs;
        if (! $request->has('drugs')) {
            $formSlots = ['', ''];
        } elseif (count($formSlots) === 1) {
            $formSlots[] = '';
        } elseif (count($formSlots) === 0) {
            $formSlots = ['', ''];
        }

        $sectionKeys = config('prospectus.sections');
        $locale = app()->getLocale();

        return view('web.compare', compact('drugs', 'allDrugs', 'sectionKeys', 'locale', 'slugs', 'formSlots'));
    }
}
