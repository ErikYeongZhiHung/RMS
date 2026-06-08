<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Room;
use App\Models\RentPayment;
use App\Models\RoomAssignment;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $selectedUser = $request->user_id;
        $selectedRoom = $request->room_id;

        // ================= DROPDOWN DATA =================
        $assignedUsers = User::whereHas('roomAssignment')->where('role', 'resident')->get();

        $assignedRooms = Room::whereHas('assignments')->get();

       // ================= BASIC COUNTS =================
        $totalRooms = Room::count();
        $totalResidents = User::where('role', 'resident')->count();

        $occupiedRooms = RoomAssignment::where('room_status', 'active')->count();
        $vacantRooms = $totalRooms - $occupiedRooms;

        // ================= RENT CALCULATION =================
        $assignments = RoomAssignment::with('room', 'user')->get();

        $totalRent = 0;
        $paidRent = 0;
        $unpaidRent = 0;

        foreach ($assignments as $assignment) {

            // 🔥 FILTER USER
            if ($selectedUser && $assignment->user_id != $selectedUser) {
                continue;
            }

            // 🔥 FILTER ROOM
            if ($selectedRoom && $assignment->room_id != $selectedRoom) {
                continue;
            }

            $room = $assignment->room;
            $user = $assignment->user;

            if (!$room || !$user)
                continue;

            $start = Carbon::parse($assignment->assigned_at)->startOfMonth();
            $end = Carbon::now()->startOfMonth();

            while ($start <= $end) {

                $monthKey = $start->format('Y-m');

                if ($startDate && $endDate) {
                    if ($monthKey < $startDate || $monthKey > $endDate) {
                        $start->addMonth();
                        continue;
                    }
                }

                $rentAmount = $room->monthly_rent ?? 0;

                $isPaid = RentPayment::where('user_id', $user->id)
                    ->where('month', $monthKey)
                    ->exists();

                $totalRent += $rentAmount;

                if ($isPaid) {
                    $paidRent += $rentAmount;
                } else {
                    $unpaidRent += $rentAmount;
                }

                $start->addMonth();
            }
        }

        return view('admin.reports.index', compact(
            'totalRooms',
            'totalResidents',
            'totalRent',
            'paidRent',
            'unpaidRent',
            'occupiedRooms',
            'vacantRooms',
            'assignedUsers',
            'assignedRooms'
        ));
    }
}