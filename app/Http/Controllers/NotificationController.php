<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Maintenance;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(10);
        return view('backend.notifications.index', compact('notifications'));
    }
    public function read($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($notification) {
            $notification->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    }

    public function show($id)
    {
        $maintenance = Maintenance::with('user.roomAssignment.room')->findOrFail($id);
        return view('backend.maintenance.show', compact('maintenance'));
    }
}