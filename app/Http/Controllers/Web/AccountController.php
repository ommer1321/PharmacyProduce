<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use App\Models\Favorite;
use App\Models\SearchHistory;
use App\Models\UserNote;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function favorites()
    {
        $drugs = auth()->user()->favorites()->with('ingredients')->get();

        return view('web.account.favorites', compact('drugs'));
    }

    public function history()
    {
        $histories = SearchHistory::where('user_id', auth()->id())
            ->latest()
            ->limit(50)
            ->get();

        return view('web.account.history', compact('histories'));
    }

    public function toggleFavorite(Drug $drug)
    {
        $user = auth()->user();

        if ($user->favorites()->where('drug_id', $drug->id)->exists()) {
            $user->favorites()->detach($drug->id);

            return back()->with('success', __('messages.removed_from_favorites'));
        }

        $user->favorites()->attach($drug->id);

        return back()->with('success', __('messages.added_to_favorites'));
    }

    public function saveNote(Request $request, Drug $drug)
    {
        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:5000'],
        ]);

        UserNote::updateOrCreate(
            ['user_id' => auth()->id(), 'drug_id' => $drug->id],
            ['body' => $validated['body'] ?? '']
        );

        return back()->with('success', __('messages.note_saved'));
    }
}
