<x-app.header title="All Rooms" />
<div class="content-area fade-in d-flex align-items-center">
    <div class="w-100">
        <div class="data-section">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Room List</h2>
                    <p class="text-muted mb-0" style="font-size: 13px;">
                        Overview of all rooms.
                    </p>
                </div>
                <div class="section-actions">
                    <a href="{{ route('admin.rooms.store') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        <span>Add Room</span>
                    </a>
                </div>
            </div>
            <div class="table-container table-responsive" id="dataTable">
                <table class="data-table" id="msdatatable">
                    <thead>
                        <tr>
                            <th>SR #</th>
                            <th>Room Number</th>
                            <th>Type</th>
                            <th>Capacity</th>
                            <th>Monthly Rent</th>
                            <!-- <th>Created Date</th> -->
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rooms as $key => $room)
                            <tr>
                                <td>
                                    <span class="pump-id">
                                        RM{{ str_pad($room->id, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td><span class="status-badge status-online">{{ $room->room_number }}</span></td>
                                <td style="text-transform:capitalize">{{ $room->type ?? 'N/A' }}</td>
                                <td>{{ $room->capacity }}</td>
                                <td>MYR {{ $room->monthly_rent }}</td>
                                <!-- <td>
                                    <span class="revenue-amount">
                                        {{ $room->created_at->format('d M Y') }}
                                    </span>
                                </td> -->
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-outline"
                                            onclick="toggleDropdown('actionDropdown{{ $room->id }}')"
                                            style="padding: 6px 12px; font-size: 12px;">
                                            <span>Actions</span>
                                            <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                                        </button>
                                        <div class="dropdown-menu" id="actionDropdown{{ $room->id }}">
                                            {{-- Edit --}}
                                            <a href="{{ route('admin.rooms.edit', $room->id) }}" class="dropdown-item">
                                                <i class="fas fa-edit"></i>
                                                <span>Edit</span>
                                            </a>
                                            <div style="border-top: 1px solid var(--gray-200); margin: 8px 0;"></div>
                                            {{-- Delete --}}
                                            <form action="{{ route('admin.rooms.delete', $room->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this room?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item btn-as-link">
                                                    <i class="fas fa-trash"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<x-app.footer />