<x-app.header title="Resident Room Assignment" />
<div class="content-area">
    <div class="data-section">
        <div class="section-header">
            <div>
                <h2 class="section-title">Resident Directory</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Manage and assign rooms to all registered residents from a centralized view.
                </p>
            </div>
            @if(request('search'))
                <div class="mb-2">
                    <span class="status-badge @if(request('search') == 'unassigned') status-offline
                                    @else status-online @endif">
                        Filter: {{ ucfirst(str_replace('_',' ', request('search'))) }}
                    </span>
                </div>
            @endif
            <div class="section-actions">
                <form method="GET" action="{{ route('admin.residents.assign.view') }}" class="d-flex align-items-center gap-2">
                    <label>Filter:</label>
                    <select name="search" class="form-control" onchange="this.form.submit()">
                        <option value="">All Residents</option>
                        <option value="assigned" {{ request('search') == 'assigned' ? 'selected' : '' }}>
                            Assigned Rooms
                        </option>
                        <option value="unassigned" {{ request('search') == 'unassigned' ? 'selected' : '' }}>
                            Unassigned Residents
                        </option>
                    </select>
                </form>
            </div>
        </div>
        <div class="table-container table-responsive" id="dataTable">
            <table class="data-table" id="msdatatable">
                <thead>
                    <tr>
                        <th>Resident Name</th>
                        <th>Resident Email</th>
                        <th>Room</th>
                        <th>Entry Card</th>
                        <th>Card Action</th>
                        <th>Assign Room</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($residents as $user)
                    @php
                     $user->roomAssignment = App\Models\RoomAssignment::where('user_id', $user->id)->first();
                     if($user->roomAssignment) {
                        $user->room = App\Models\Room::find($user->roomAssignment->room_id ?? '')->room_number ?? '';
                     }                     
                    @endphp
                    <tr>
                        <td>{{ $user->first_name . ' ' . $user->last_name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="status-badge {{ $user->roomAssignment && $user->roomAssignment->room_status === 'active' ? 'status-online' : 'status-offline' }}">
                                {{ $user->roomAssignment && $user->roomAssignment->room_status === 'active' ? 'Assigned' : 'Not Assigned' }}
                            </span>
                        </td>
                        <td>
                            @if($user->entryCard)
                                {{-- CARD INFO --}}
                                <div style="margin-bottom:6px;">
                                    <strong>{{ $user->entryCard->card_number }}</strong>
                                     <span class="ms-2 status-badge {{ $user->entryCard->status ? 'status-online' : 'status-offline' }}">
                                        {{ $user->entryCard->status ? 'Active' : 'Blocked' }}
                                    </span>
                                </div>
                            @else
                                <span class="text-muted">No Card Issued</span>
                            @endif
                        </td>
                         <td>
                            @if($user->entryCard)
                               {{-- ACTION BUTTON (HERE IS THE PLACE) --}}
                                <div style="display:flex; gap:5px; margin-top:5px;">
                                    @if($user->entryCard->status)
                                        <form method="POST" action="{{ route('admin.entry.cards.block', $user->entryCard->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-danger">
                                                Block
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.entry.cards.unblock', $user->entryCard->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-success">
                                                Unblock
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted">---</span>
                            @endif
                        </td>
                        <!-- <td>
                            @if($user->roomAssignment && $user->roomAssignment->room_status === 'active')
                                
                                <form method="POST" action="{{ route('admin.residents.unassign', $user->roomAssignment->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning"
                                        onclick="return confirm('Are you sure you want to vacate this room?')">
                                        Vacate 
                                    </button>
                                    @if($user->room) <span class="status-badge status-online">{{ $user->room }}</span> @endif
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.residents.assign.store', $user->id) }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-8">
                                            <select name="room_id" class="form-control" required>
                                                <option value="">Select Room</option>
                                                @foreach(App\Models\Room::all() as $room)
                                                    <option value="{{ $room->id }}">
                                                        {{ $room->room_number }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-primary">Assign</button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </td> -->
                        <td>
                            <a href="{{ route('admin.residents.details', $user->id) }}"
                                class="btn btn-sm btn-success">
                                <i class="fas fa-eye"></i>View Details
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<x-app.footer />