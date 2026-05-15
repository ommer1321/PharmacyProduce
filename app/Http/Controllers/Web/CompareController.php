<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index(Request $request)
    {
        $slugs = array_filter((array) $request->get('drugs', []));
        $slugs = array_slice($slugs, 0, 3);

        $drugs = Drug::with(['ingredients', 'prospectuses.sections'])
            ->whereIn('slug', $slugs)
            ->get();

        $allDrugs = Drug::orderBy('trade_name')->get(['id', 'trade_name', 'slug']);

        $sectionKeys = config('prospectus.sections');
        $locale = app()->getLocale();

        return view('web.compare', compact('drugs', 'allDrugs', 'sectionKeys', 'locale', 'slugs'));
    }
}
