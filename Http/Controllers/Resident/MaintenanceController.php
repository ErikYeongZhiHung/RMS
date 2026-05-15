<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RoomAssignment;
use App\Models\Maintenance;
use App\Models\Notification;

class MaintenanceController extends Controller
{
    public function index()
    {
        $requests = Maintenance::where('user_id', auth()->id())->latest()->get();
        $roomNumber = auth()->user()->roomAssignment->room->room_number ?? null;
        if($roomNumber == null){
            return back()->with('error','No room has been assigned to you yet.');
        }
        $card = \App\Models\EntryCard::where('resident_id', auth()->id())->first();
        return view('resident.maintenance', compact('requests', 'card'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required'
        ]);

       $maintenance = Maintenance::create([
            'user_id' => auth()->id(),
            'description' => $request->description,
        ]);

        $users = User::whereIn('role', ['admin', 'staff'])->get();
        $roomNumber = auth()->user()->roomAssignment->room->room_number ?? 'Unassigned Room';
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title' => $request->description,
                'type' => 'maintenance',
                'ref_id' => $maintenance->id,
                'message' => 'New maintenance request from Room ' . $roomNumber,
                'link' => route('admin.maintenance.show', $maintenance->id)
            ]);
        }
        return back()->with('success','Request submitted');
    }

    public function adminIndex(Request $request)
    {
        $query = Maintenance::with('user')->latest();
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $requests = $query->get();
        return view('backend.maintenance.index', compact('requests'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $maintenance = Maintenance::findOrFail($id);
        $maintenance->update([
            'status' => $request->status
        ]);
        // notify resident
        Notification::create([
            'user_id' => $maintenance->user_id,
            'title' => $request->description,
            'type' => 'maintenance_update',
            'ref_id' => $maintenance->id,
            'message' => 'Your maintenance request is now ' . str_replace('_',' ', $request->status),
            'link' => route('admin.maintenance.show', $maintenance->id)
        ]);
        return back()->with('success', 'Status updated successfully');
    }

}
