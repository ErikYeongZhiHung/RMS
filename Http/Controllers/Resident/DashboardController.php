<?php
namespace App\Http\Controllers\Resident;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RoomAssignment;
use App\Models\RentPayment;
use Carbon\Carbon;
class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        // Notifications
        $readNotifications = $user->notifications()->where('is_read', true)->count();
        $unreadNotifications = $user->notifications()->where('is_read', false)->count();
        // Room Assignment
        $assignment = RoomAssignment::with('room')
            ->where('user_id', $user->id)
            ->first();
        $paidTotal = 0;
        $unpaidTotal = 0;
        $totalRent = 0;
        if ($assignment) {
            $room = $assignment->room;
            $start = Carbon::parse($assignment->assigned_at)->startOfMonth();
            $end = Carbon::now()->startOfMonth();
            while ($start <= $end) {
                $monthKey = $start->format('Y-m');
                $paid = RentPayment::where('user_id', $user->id)
                    ->where('month', $monthKey)
                    ->first();
                if ($paid) {
                    $paidTotal += $room->monthly_rent;
                } else {
                    $unpaidTotal += $room->monthly_rent;
                }
                $start->addMonth();
            }
            $totalRent = $paidTotal + $unpaidTotal;
        }
        return view('resident.dashboard', compact(
            'readNotifications',
            'unreadNotifications',
            'totalRent',
            'paidTotal',
            'unpaidTotal'
        ));
    }
    public function myRoom()
    {
        $user = auth()->user();
        $assignment = RoomAssignment::with('room')->where('user_id', $user->id)->first();
        return view('resident.my_room', compact('assignment'));
    }
}
