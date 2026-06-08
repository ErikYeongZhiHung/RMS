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
            'request_received_at' => now(),  // Auto-set timeline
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

    // NEW: Resident view single maintenance request with timeline
    public function show($id)
    {
        $maintenance = Maintenance::where('user_id', auth()->id())
                        ->with('user')
                        ->findOrFail($id);
        
        // Prepare timeline steps for resident view
        $timelineSteps = $this->getTimelineSteps($maintenance);
        
        return view('resident.maintenance_show', compact('maintenance', 'timelineSteps'));
    }

    // NEW: Helper method to get timeline steps
    private function getTimelineSteps($maintenance)
    {
        return [
            [
                'title' => 'Request Received',
                'description' => 'Your maintenance request has been submitted successfully.',
                'status' => $maintenance->request_received_at ? 'completed' : 'pending',
                'date' => $maintenance->request_received_at,
                'icon' => 'fa-inbox'
            ],
            [
                'title' => 'Repairman Assigned',
                'description' => 'A repairman has been assigned to your request.',
                'status' => $maintenance->repairman_assigned_at ? 'completed' : 
                           ($maintenance->status == 'in_progress' ? 'in_progress' : 'pending'),
                'date' => $maintenance->repairman_assigned_at,
                'icon' => 'fa-user-cog'
            ],
            [
                'title' => 'Repair Started',
                'description' => 'Repair work has started on your issue.',
                'status' => $maintenance->repair_started_at ? 'completed' :
                           ($maintenance->repairman_assigned_at ? 'in_progress' : 'pending'),
                'date' => $maintenance->repair_started_at,
                'icon' => 'fa-tools'
            ],
            [
                'title' => 'Repair Completed',
                'description' => 'Your maintenance request has been completed.',
                'status' => $maintenance->repair_completed_at ? 'completed' : 'pending',
                'date' => $maintenance->repair_completed_at,
                'icon' => 'fa-check-circle'
            ],
        ];
    }

    // Note: adminIndex and updateStatus are for ADMIN only, they should be in Admin controller
    // Remove these from Resident controller or keep them but they won't be used
}