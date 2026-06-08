<x-app.header title="Admin Dashboard" />
<!-- Content Area -->
<div class="content-area fade-in">
    <!-- Statistics Cards -->
    <div class="stats-grid">
    <!-- Total Rooms -->
    <a href="{{ route('admin.rooms.index') }}" style="text-decoration:none;">
        <div class="stat-card primary">
            <div class="stat-header">
                <div class="stat-icon primary">
                    <i class="fas fa-door-open"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalRooms }}</div>
            <div class="stat-label">Total Rooms</div>
        </div>
    </a>
    <!-- Total Staff -->
     <a href="{{ route('admin.staff.view') }}" style="text-decoration:none;">
    <div class="stat-card success">
        <div class="stat-header">
            <div class="stat-icon success">
                <i class="fas fa-user-tie"></i>
            </div>
        </div>
        <div class="stat-value">{{ $totalStaff }}</div>
        <div class="stat-label">Total Staff</div>
    </div>
    </a>
    <!-- Total Residents -->
     <a href="{{ route('admin.residents.index') }}" style="text-decoration:none;">
    <div class="stat-card success">
        <div class="stat-header">
            <div class="stat-icon success">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="stat-value">{{ $residents->count() }}</div>
        <div class="stat-label">Total Residents</div>
    </div>
    </a>
    <!-- Unassigned Residents -->
     <a href="{{ route('admin.residents.assign.view') }}" style="text-decoration:none;">
    <div class="stat-card danger">
        <div class="stat-header">
            <div class="stat-icon danger">
                <i class="fas fa-user-slash"></i>
            </div>
        </div>
        <div class="stat-value">{{ $unassignedResidents }}</div>
        <div class="stat-label">Unassigned Residents</div>
    </div>
    </a>
    <!-- Unread Notifications -->
     <a href="{{ route('notifications.index') }}" style="text-decoration:none;">
    <div class="stat-card warning">
        <div class="stat-header">
            <div class="stat-icon warning">
                <i class="fas fa-bell"></i>
            </div>
        </div>
        <div class="stat-value">{{ $unreadNotifications }}</div>
        <div class="stat-label">Unread Notifications</div>
    </div>
    </a>
</div>
    <!-- Pump Status Table -->
    <div class="data-section">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Last 5 Staff List</h2>
                    <p class="text-muted mb-0" style="font-size: 13px;">
                        Overview of all registered staff members.
                    </p>
                </div>
                <div class="section-actions">
                    <a href="{{route('admin.staff.store')}}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        <span>Add Staff</span>
                    </a>
                </div>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>SR #</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Register Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staffs as $key => $staff)
                            @php
                                if ($key > 4)
                                    continue;
                            @endphp
                            <tr>
                                <td>
                                    <span class="pump-id">
                                        SR{{ str_pad($staff->id, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>{{ $staff->first_name }} {{ $staff->last_name }}</td>
                                <td>{{ $staff->email }}</td>
                                <td>
                                    <span class="status-badge {{ $staff->status ? 'status-online' : 'status-offline' }}">
                                        {{ $staff->status ? 'Active' : 'Deactivate' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="revenue-amount">
                                        {{ $staff->created_at->format('d M Y') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
</div>
<x-app.footer />