<x-app.header title="Staff Dashboard" />
<!-- Content Area -->
<div class="content-area fade-in">
    <!-- Pump Status Table -->
    <div class="data-section mb-4">
        <div class="message p-4">
            <h5 class="mb-1">
                Hey {{ auth()->user()->first_name . ' ' . auth()->user()->last_name }},
            </h5>

            <p class="mb-0 text-muted">
                You are now logged in to your
                <strong>
                    {{ ucfirst(auth()->user()->role) }}
                </strong> dashboard.
            </p>
        </div>
    </div>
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
        <a href="{{ route('admin.residents.index') }}" style="text-decoration:none;">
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
</div>
</div>
<x-app.footer />