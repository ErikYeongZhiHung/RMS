<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EntryCard;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EntryCardController extends Controller
{
    public function index()
    {
        $cards = EntryCard::with('resident')->latest()->get();
        return view('backend.entry_cards.index', compact('cards'));
    }

    public function block($id)
    {
        $card = EntryCard::findOrFail($id);

        $card->update([
            'status' => 0
        ]);

        return back()->with('success', 'Entry card blocked successfully');
    }
    public function unblock($id)
    {
        $card = EntryCard::findOrFail($id);

        $card->update([
            'status' => 1
        ]);

        return back()->with('success', 'Entry card activated successfully');
    }
}