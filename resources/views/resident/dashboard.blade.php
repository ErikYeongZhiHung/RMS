<x-app.header title="Resident Dashboard" />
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
        
        <!-- Unread Notifications -->
        <!-- <a href="{{ route('notifications.index') }}" style="text-decoration:none;">
            <div class="stat-card warning">
                <div class="stat-header">
                    <div class="stat-icon warning">
                        <i class="fas fa-bell"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $unreadNotifications }}</div>
                <div class="stat-label">Unread Notifications</div>
            </div>
        </a> -->
        {{-- PAID TOTAL --}}
        <a href="{{ route('resident.rent.index') }}" style="text-decoration:none;">
            <div class="col-md-12">
                <div class="stat-card warning">
                    <div class="stat-header">
                        <div class="stat-icon warning">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        MYR {{ number_format($totalRent, 2) }}
                    </div>
                    <div class="stat-label">Total Rent</div>
                </div>
            </div>
        </a>
        <a href="{{ route('resident.rent.history') }}" style="text-decoration:none;">
            <div class="col-md-12">
                <div class="stat-card success">
                    <div class="stat-header">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        MYR {{ number_format($paidTotal, 2) }}
                    </div>
                    <div class="stat-label">Total Rent Paid</div>
                </div>
            </div>
        </a>
        {{-- UNPAID TOTAL --}}
        <a href="{{ route('resident.rent.index') }}" style="text-decoration:none;">
            <div class="col-md-12">
                <div class="stat-card danger">
                    <div class="stat-header">
                        <div class="stat-icon danger">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        MYR {{ number_format($unpaidTotal, 2) }}
                    </div>
                    <div class="stat-label">Remaining Rent</div>
                </div>
            </div>
        </a>
        <a href="{{ route('notifications.index') }}" style="text-decoration:none;">
            <div class="stat-card success">
                <div class="stat-header">
                    <div class="stat-icon success">
                        <i class="fas fa-bell"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $readNotifications }}</div>
                <div class="stat-label">Total Notifications</div>
            </div>
        </a>
    </div>
</div>
</div>
<x-app.footer />