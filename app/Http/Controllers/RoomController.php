<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Room;
use App\Models\RoomAssignment;
use App\Models\Notification;
use App\Models\EntryCard;
use App\Models\ResidentPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::latest()->get();
        $roomTypes = ['single', 'double', 'shared'];
         $entryCard = EntryCard::where('resident_id', auth()->id())->latest()->first();
        return view('backend.rooms.index', compact('rooms', 'roomTypes', 'entryCard'));
    }

    public function store(Request $request)
    {
        if ($request->isMethod('get')) {
            $roomTypes = ['single', 'double', 'shared'];
            return view('backend.rooms.add', compact('roomTypes'));
        }
        $request->validate([
            'room_number' => 'required|unique:rooms',
            'capacity' => 'required|integer|min:1',
        ]);

        Room::create([
            'user_id' => auth()->id(),
            'room_number' => $request->room_number,
            'type' => $request->type,
            'capacity' => $request->capacity,
            'monthly_rent' => $request->monthly_rent,
            'unique_id' => Str::random(16),
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Room created');
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $roomTypes = ['single', 'double', 'shared'];
        return view('backend.rooms.add', compact('room', 'roomTypes'));
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $request->validate([
            'room_number' => 'required|unique:rooms,room_number,' . $room->id,
            'capacity' => 'required|integer|min:1',
        ]);

        $room->update([
            'room_number' => $request->room_number,
            'type' => $request->type,
            'capacity' => $request->capacity,
            'monthly_rent' => $request->monthly_rent,
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated');
    }

    public function delete($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return back()->with('success', 'Room deleted');
    }

     public function deleteResident($id)
    {
        $room = User::findOrFail($id);
        $room->delete();

        return back()->with('success', 'Room deleted');
    }

    public function resident()
    {
        $residents = User::where('role', 'resident')->with(['roomAssignment.room', 'entryCard'])->get();
        $residentsRoomAssignments = User::where('role', 'resident')->with('roomAssignment.room')->get();
        return view('backend.resident.index', compact('residents', 'residentsRoomAssignments'));
    }

    // all residents
    public function assignView(Request $request)
    {
        $query = User::where('role', 'resident')->with(['roomAssignment.room', 'entryCard']);
        if ($request->search == 'assigned') {
            $query->whereHas('roomAssignment');
        }
        if ($request->search == 'unassigned') {
            $query->whereDoesntHave('roomAssignment');
        }
        $residents = $query->get();
        $rooms = Room::get();
        return view('backend.rooms.assign', compact('residents', 'rooms'));
    }

    // assign room
    // public function assign(Request $request, $userId)
    // {
    //     $request->validate([
    //         'room_id' => 'required|exists:rooms,id'
    //     ]);
    //     $already = RoomAssignment::where('room_id', $request->room_id)->where('user_id', '!=', $userId)->first();
    //     if ($already) {
    //         return back()->with('error', 'Room already assigned to another resident');
    //     }
    //     // assign room
    //     $RoomAssignment = RoomAssignment::updateOrCreate(
    //         ['user_id' => $userId],
    //         [
    //             'room_id' => $request->room_id,
    //             'auth_id' => auth()->id(),
    //             'unique_id' => Str::random(16),
    //         ]
    //     );
    //     // 🔥 NOTIFICATION CREATE
    //     Notification::create([
    //         'user_id' => $userId,
    //         'title' => 'Room Assigned',
    //         'message' => 'You have been assigned a new room.',
    //         'link' => route('resident.my.room')
    //     ]);
    //     $card = EntryCard::where('resident_id', $userId)->first();
    //     if (!$card) {
    //         EntryCard::create([
    //             'resident_id' => $userId,
    //             'card_number' => strtoupper(Str::random(12)),
    //             'type' => 'rfid',
    //             'status' => 1,
    //             'issued_at' => now()
    //         ]);
    //     }

    //     return back()->with('success', 'Room assigned successfully');
    // }

 public function assign(Request $request, $userId)
{
    $request->validate([
        'room_id' => 'required|exists:rooms,id'
    ]);

    // 1. check room availability
    $roomOccupied = RoomAssignment::where('room_id', $request->room_id)
        ->where('room_status', 'active')
        ->exists();

    if ($roomOccupied) {
        return back()->with('error', 'Room already occupied');
    }

    // 2. check user active assignment
    $userHasRoom = RoomAssignment::where('user_id', $userId)
        ->where('room_status', 'active')
        ->exists();

    if ($userHasRoom) {
        return back()->with('error', 'User already has an active room');
    }

    // 3. create NEW assignment (never update old)
    RoomAssignment::create([
        'user_id' => $userId,
        'room_id' => $request->room_id,
        'auth_id' => auth()->id(),
        'unique_id' => Str::random(16),
        'room_status' => 'active',
        'assigned_at' => now(),
        'end_date' => null
    ]);

    // 4. notification
    Notification::create([
        'user_id' => $userId,
        'title' => 'Room Assigned',
        'message' => 'You have been assigned a new room.',
        'link' => route('resident.my.room')
    ]);

    // 5. entry card
    $card = EntryCard::firstOrCreate(
        ['resident_id' => $userId],
        [
            'card_number' => strtoupper(Str::random(12)),
            'type' => 'rfid',
            'status' => 1,
            'issued_at' => now()
        ]
    );

    $card->update(['status' => 1]);

    return back()->with('success', 'Room assigned & entry card activated');
}
    public function unassign($id)
    {
        $assignment = RoomAssignment::findOrFail($id);
        $assignment->update([
            'end_date' => now(),
            'room_status' => 'vacated'
        ]);

        // optional: room free karo
        $room = Room::find($assignment->room_id);
        if ($room) {
           // $room->update(['status' => 'available']);
        }

        // optional: card disable
        if ($assignment->resident && $assignment->resident->entryCard) {
            $assignment->resident->entryCard->update(['status' => 0]);
        }

        return back()->with('success', 'Room vacated successfully');
    }

    public function residentDetails($id)
    {
        $resident = User::with(['entryCard', 'roomAssignment.room'])->findOrFail($id);
        $preferences = ResidentPreference::where('user_id', $id)->get();
        return view('backend.resident.details', compact('resident', 'preferences'));
    }
}