<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Drug;

class HomeController extends Controller
{
    public function index()
    {
        $recentDrugs = Drug::with('ingredients')
            ->latest()
            ->limit(6)
            ->get();

        return view('web.home', compact('recentDrugs'));
    }
}
