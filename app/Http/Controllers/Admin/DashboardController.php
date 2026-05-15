<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use App\Models\Prospectus;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'drugs' => Drug::count(),
            'draft' => Prospectus::where('status', 'draft')->count(),
            'published' => Prospectus::where('status', 'published')->count(),
        ];

        $recentDrugs = Drug::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentDrugs'));
    }
}
