<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Room;
use App\Models\RoomAssignment;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index()
    {
        $residents = User::where('role', 'resident')->get();
        $staffs = User::where('role', 'staff')->get();
        $totalRooms = Room::count();
        $totalStaff = $staffs->count();
        $assignedRoomCount = RoomAssignment::count();
        $unassignedResidents = User::where('role', 'resident')->whereDoesntHave('roomAssignment')->count();
        $unreadNotifications = auth()->user()->notifications()->where('is_read', false)->count();
        return view('staff.dashboard', compact(
            'staffs',
            'totalStaff',
            'residents',
            'totalRooms',
            'assignedRoomCount',
            'unassignedResidents',
            'unreadNotifications'
        ));
    }

}
