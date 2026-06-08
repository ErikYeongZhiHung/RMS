<x-app.header title="Reports" />
<div class="content-area">
    <div class="data-section">
        {{-- HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">System Reports</h2>
                <p class="text-muted mb-0">Overview of rooms, residents & rent</p>
            </div>
        </div>
        {{-- FILTER --}}
        <form method="GET" class="card p-3 mb-3 shadow-sm border-0">
            <div class="row g-2">
                {{-- RESIDENT FILTER --}}
                <div class="col-md-3">
                    <label>Assigned Resident</label>
                    <select name="user_id" class="form-control">
                        <option value="">All Residents</option>
                        @foreach($assignedUsers as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->first_name }} {{ $user->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- ROOM FILTER --}}
                <div class="col-md-3">
                    <label>Assigned Room</label>
                    <select name="room_id" class="form-control">
                        <option value="">All Rooms</option>
                        @foreach($assignedRooms as $room)
                            <option value="{{ $room->id }}" {{ request('room_id') == $room->id ? 'selected' : '' }}>
                                {{ $room->room_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- START --}}
                <div class="col-md-2">
                    <label>Start</label>
                    <input type="month" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                {{-- END --}}
                <div class="col-md-2">
                    <label>End</label>
                    <input type="month" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                {{-- BUTTON --}}
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100 justify-content-center" style="padding:12px;">
                       <i class="fas fa-filter me-1"></i> Apply Filter
                    </button>
                    <a href="{{ route('admin.reports') }}" class="btn btn-secondary ms-2" style="padding:12px;">
                        <i class="fas fa-sync-alt"></i> Reset
                    </a>    
                </div>
            </div>
        </form>
        {{-- STATS --}}
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card p-3 text-center shadow-sm">
                    <h6>Total Rooms</h6>
                    <h4>{{ $totalRooms }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 text-center shadow-sm">
                    <h6>Occupied Rooms</h6>
                    <h4 class="text-success">{{ $occupiedRooms }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 text-center shadow-sm">
                    <h6>Vacant Rooms</h6>
                    <h4 class="text-danger">{{ $vacantRooms }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 text-center shadow-sm">
                    <h6>Total Residents</h6>
                    <h4>{{ $totalResidents }}</h4>
                </div>
            </div>
        </div>
        <div class="row g-3 mt-2">
            <div class="col-md-4">
                <div class="card p-3 text-center shadow-sm">
                    <h6>Total Rent</h6>
                    <h4>MYR {{ $totalRent }}</h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 text-center shadow-sm">
                    <h6>Received Rent</h6>
                    <h4 class="text-success">MYR {{ $paidRent }}</h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 text-center shadow-sm">
                    <h6>Remaining Rent</h6>
                    <h4 class="text-danger">MYR {{ $unpaidRent }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<x-app.footer />