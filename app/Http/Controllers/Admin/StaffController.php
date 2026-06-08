<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = User::where('role', 'staff')->get();
        return view('admin.staff.view', compact('staffs'));
    }

    public function store(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('admin.staff.add');
        }

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'show_password' => $request->password,
            'unique_id' => Str::random(16),
            'role' => 'staff',
        ]);
        return back()->with('success', 'Staff account created successfully.');
    }

    public function edit($id)
    {
        $staff = User::findOrFail($id);
        return view('admin.staff.add', compact('staff'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $staff->id,
        ]);

        $staff->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.staff.view')
            ->with('success', 'Staff updated successfully.');
    }

    // STATUS TOGGLE (Activate/Deactivate)
    public function toggleStatus($id)
    {
        $staff = User::findOrFail($id);

        $staff->status = $staff->status ? 0 : 1;
        $staff->save();

        return back()->with('success', 'Status updated successfully.');
    }

    // DELETE
    public function delete($id)
    {
        $staff = User::findOrFail($id);
        $staff->delete();

        return back()->with('success', 'Staff deleted successfully.');
    }

}
