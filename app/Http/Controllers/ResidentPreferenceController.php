<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResidentPreference;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ResidentPreferenceController extends Controller
{
    /**
     * Show form
     */
    public function create()
    {
        return view('resident.preferences.add');
    }

    /**
     * Store data
     */
    public function store(Request $request)
{
    $request->validate([
        'room_type' => 'required',
    ]);

    ResidentPreference::create([
        'user_id' => Auth::id(),
        'room_type' => $request->room_type,
        'preferred_floor' => $request->preferred_floor,
        'preferences' => $request->preferences ?? [],
        'additional_notes' => $request->additional_notes,
        'status' => 'pending',
        'unique_id' => Str::random(16),
    ]);

    return redirect()->route('resident.preferences.view')
        ->with('success', 'Preferences saved successfully!');
}

    /**
     * View listing
     */
    public function index()
    {
        $preferences = ResidentPreference::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('resident.preferences.view', compact('preferences'));
    }
}