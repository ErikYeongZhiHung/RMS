<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Profile Page
  public function profile(Request $request)
    {
        if ($request->isMethod('get')) {
            $residentCount = User::where('role', 'resident')->count();
            return view('resident.profile', compact('residentCount'));
        }

        $user = auth()->user();

        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'phone_no'   => 'required|string|max:20',

            'carpark_required' => 'nullable|integer|min:0|max:7',
            'vehicle_numbers'  => 'nullable|array',
            'vehicle_numbers.*'=> 'nullable|string|max:50',
        ]);

        $user->update([
            'first_name'       => $request->first_name,
            'last_name'        => $request->last_name,
            'email'            => $request->email,
            'phone_no'         => $request->phone_no,
            'carpark_required' => $request->carpark_required,
            'vehicle_numbers' => $request->vehicle_numbers,
            'carpark_reason' => $request->carpark_reason,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    // ✔ Update Password
    public function password(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required',
            'password'     => 'required|min:8|confirmed',
        ]);

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}