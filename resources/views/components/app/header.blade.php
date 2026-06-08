@php
    $notifications = auth()->user()->notifications()->latest()->get();
    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
    $card = \App\Models\EntryCard::where('resident_id', auth()->id())->first();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{asset('uploads/favicon.png')}}">
    <title>{{ $title }}</title>
    <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body class="{{ auth()->user()->role ?? 'guest' }}-dashboard">
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <!-- Logo -->
        <div class="sidebar-header">
            <a href="#" class="sidebar-brand">
                <div class="brand-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="brand-text">
                    <h4>Smart Resident</h4>
                    <p>Management System</p>
                </div>
            </a>
        </div>
        <div class="sidebar-nav">
            <!-- Dashboard -->
            <div class="nav-section">
                <div class="nav-section-title">Main</div>
                <div class="nav-item">
                    <a href="{{ 
                    auth()->user()->role == 'admin' ? route('admin.dashboard') :
    (auth()->user()->role == 'staff' ? route('staff.dashboard') : route('resident.dashboard')) 
                }}" class="nav-link 
                {{ request()->routeIs('admin.dashboard') || request()->routeIs('staff.dashboard') || request()->routeIs('resident.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
            <!-- Admin Only -->
            @if (auth()->user()->role == 'admin')
                <!-- Staff Management -->
                <div class="nav-section">
                    <div class="nav-section-title">Staff Management</div>
                    <div class="nav-item {{ request()->routeIs('admin.staff.*') ? 'open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}"
                            onclick="toggleSubmenu('staffSubmenu', this)">
                            <i class="fas fa-user-tie"></i>
                            <span>Staff</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="submenu {{ request()->routeIs('admin.staff.*') ? 'show' : '' }}" id="staffSubmenu">
                            <a href="{{ route('admin.staff.view') }}"
                                class="nav-link {{ request()->routeIs('admin.staff.view') ? 'active' : '' }}">
                                <i class="fas fa-id-badge"></i>
                                <span>All Staff</span>
                            </a>
                            <a href="{{ route('admin.staff.store') }}"
                                class="nav-link {{ request()->routeIs('admin.staff.store') ? 'active' : '' }}">
                                <i class="fas fa-user-plus"></i>
                                <span>Add Staff</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
            @if (auth()->user()->role == 'admin' || auth()->user()->role == 'staff')
                <div class="nav-section">
                    <div class="nav-section-title">Resident Management</div>
                    <div
                        class="nav-item 
                            {{ request()->routeIs('admin.residents.*') || request()->routeIs('admin.rooms.*') ? 'open' : '' }}">
                        <a href="#"
                            class="nav-link 
                               {{ request()->routeIs('admin.residents.*') || request()->routeIs('admin.rooms.*') ? 'active' : '' }}"
                            onclick="toggleSubmenu('residentSubmenu', this)">
                            <i class="fas fa-users"></i>
                            <span>Resident Management</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="submenu 
                                {{ request()->routeIs('admin.residents.*') || request()->routeIs('admin.rooms.*') ? 'show' : '' }}"
                            id="residentSubmenu">
                            <!-- Residents -->
                            <a href="{{ route('admin.residents.index') }}"
                                class="nav-link {{ request()->routeIs('admin.residents.index') ? 'active' : '' }}">
                                <i class="fas fa-id-badge"></i>
                                <span>All Residents</span>
                            </a>
                            <!-- Rooms -->
                            <a href="{{ route('admin.rooms.index') }}"
                                class="nav-link {{ request()->routeIs('admin.rooms.index') ? 'active' : '' }}">
                                <i class="fas fa-door-open"></i>
                                <span>All Rooms</span>
                            </a>
                            <a href="{{ route('admin.rooms.store') }}"
                                class="nav-link {{ request()->routeIs('admin.rooms.store') ? 'active' : '' }}">
                                <i class="fas fa-plus"></i>
                                <span>Add Room</span>
                            </a>
                            <!-- Assign Room -->
                            <a href="{{ route('admin.residents.assign.view') }}"
                                class="nav-link {{ request()->routeIs('admin.residents.assign.*') ? 'active' : '' }}">
                                <i class="fas fa-exchange-alt"></i>
                                <span>Assign Room</span>
                            </a>
                            <a href="{{ route('admin.entry.cards.index') }}"
                                class="nav-link {{ request()->routeIs('admin.entry.cards.*') ? 'active' : '' }}">
                                <i class="fas fa-id-badge"></i>
                                <span>Entry Cards</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Maintenance</div>
                    <div class="nav-item">
                        <a href="{{ route('admin.maintenance.index') }}"
                            class="nav-link {{ request()->routeIs('admin.maintenance.*') ? 'active' : '' }}">
                            <i class="fas fa-tools"></i>
                            <span>Maintenance Requests</span>
                        </a>
                    </div>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Rent</div>
                    <div class="nav-item">
                        <a href="{{ route('admin.rent.index') }}"
                            class="nav-link {{ request()->routeIs('admin.rent.*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>Rent Management</span>
                        </a>
                    </div>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Reports</div>
                    <div class="nav-item">
                        <a href="{{ route('admin.reports') }}"
                            class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i>
                            <span>General Report</span>
                        </a>
                    </div>
                </div>
            @endif
            @if(auth()->user()->role == 'resident')
               <!-- Resident Preferences -->
                <div class="nav-section">
                    <div class="nav-section-title">Preferences</div>
                    <div class="nav-item {{ request()->routeIs('resident.preferences.*') ? 'open' : '' }}">
                        <a href="#"
                            class="nav-link {{ request()->routeIs('resident.preferences.*') ? 'active' : '' }}"
                            onclick="toggleSubmenu('preferencesSubmenu', this)">
                            <i class="fas fa-bed"></i>
                            <span>Management</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="submenu {{ request()->routeIs('resident.preferences.*') ? 'show' : '' }}"
                            id="preferencesSubmenu">
                            <a href="{{ route('resident.preferences.view') }}"
                                class="nav-link {{ request()->routeIs('resident.preferences.view') ? 'active' : '' }}">

                                <i class="fas fa-list"></i>
                                <span>All Preferences</span>
                            </a>
                            <a href="{{ route('resident.preferences.create') }}"
                                class="nav-link {{ request()->routeIs('resident.preferences.create') ? 'active' : '' }}">

                                <i class="fas fa-plus-circle"></i>
                                <span>Add Preference</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">My Account</div>
                    <div class="nav-item">
                        <a href="{{ route('resident.my.room') }}"
                            class="nav-link {{ request()->routeIs('resident.my.room') ? 'active' : '' }}">
                            <i class="fas fa-door-open"></i>
                            <span>My Room</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('resident.maintenance') }}"
                            class="nav-link {{ request()->routeIs('resident.maintenance') ? 'active' : '' }}">
                            <i class="fas fa-tools"></i>
                            <span>Maintenance</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('resident.rent.index') }}"
                            class="nav-link {{ request()->routeIs('resident.rent.index') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>Rent</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('resident.rent.history') }}"
                            class="nav-link {{ request()->routeIs('resident.rent.history') ? 'active' : '' }}">
                            <i class="fas fa-history"></i>
                            <span>Rent History</span>
                        </a>
                    </div>
                     <div class="nav-item">
                        <a href="{{ route('notifications.index') }}"
                            class="nav-link {{ request()->routeIs('notifications.index') ? 'active' : '' }}">
                            <i class="fas fa-bell"></i>
                            <span>Notifications</span>
                        </a>
                    </div>
                </div>
            @endif
            <!-- Settings -->
            <div class="nav-section">
                <!-- <div class="nav-section-title">Settings</div> -->
                <!-- <div class="nav-item {{ request()->routeIs('*.profile') ? 'open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('*.profile') ? 'active' : '' }}"
                        onclick="toggleSubmenu('settingsSubmenu', this)">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="submenu {{ request()->routeIs('*.profile') ? 'show' : '' }}" id="settingsSubmenu">
                        <a href="{{ 
                        auth()->user()->role == 'admin' ? route('admin.profile') :
    (auth()->user()->role == 'staff' ? route('staff.profile') : route('resident.profile')) 
                    }}" class="nav-link {{ request()->routeIs('*.profile') ? 'active' : '' }}">
                            <i class="fas fa-user"></i>
                            <span>Profile</span>
                        </a>
                    </div>
                </div> -->
                <!-- Logout -->
                <div class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link" style="color: var(--danger);">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-content">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <button class="sidebar-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                <div class="topbar-actions">
                    <!-- Notification -->
                    <div class="dropdown">
                        <div class="topbar-notification" onclick="toggleDropdown('notificationDropdown')"
                            style="cursor: pointer;">
                            <i class="fas fa-bell"></i>
                            @if($unreadCount > 0)
                                <span class="notification-badge">{{ $unreadCount }}</span>
                            @endif
                        </div>
                        <div class="dropdown-menu notification-menu" id="notificationDropdown"
                            style="max-width:380px;width: 380px;">
                            <div class="dropdown-header p-3">
                                <h6 class="text-dark">Notifications</h6>
                            </div>
                            <hr class="m-0 text-dark">
                            <div class="notification-content" style="max-height:350px;overflow-y: auto;">
                                @forelse($notifications as $notification)
                                    <a href="{{ $notification->link }}" class="dropdown-item"
                                        style="{{ $notification->is_read ? '' : 'background-color: rgb(221, 238, 255)' }}"
                                        onclick="return markAsRead(event, {{ $notification->id }}, this)">
                                        <div class="d-flex justify-content-between">
                                            <span>
                                                <i class="fas fa-bell text-primary"></i>
                                            </span>
                                            <div class="w-100 d-flex justify-content-between">
                                                <p class="m-0 me-3" style="white-space: normal;">
                                                    {{ $notification->message }}
                                                </p>
                                                <small class="m-0">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </div>
                                    </a>
                                    <hr class="m-0 text-dark">
                                @empty
                                    <p class="text-center text-dark">No notifications</p>
                                @endforelse
                            </div>
                            @if($notifications->count() > 0)
                                <hr class="m-0 text-dark">
                                <div class="dropdown-footer text-center p-3">
                                    <a class="text-dark" href="{{ route('notifications.index') }}"
                                        style="text-decoration:none-;">See all notifications</a>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="dropdown">
                        <div class="topbar-user" onclick="toggleDropdown('userDropdown')"
                            style="background: aliceblue;">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->first_name, 0, 1) . substr(auth()->user()->last_name, 0, 1)) }}
                            </div>
                            <div class="user-info text-center">
                                <h6>{{ auth()->user()->first_name }}</h6>
                                <p>{{ auth()->user()->role == 'admin' ? 'Administrator' : ucfirst(auth()->user()->role) }}
                                </p>
                            </div>
                            <i class="fas fa-chevron-down" style="font-size: 12px; color: var(--gray-400);"></i>
                        </div>
                        <div class="dropdown-menu" id="userDropdown">
                            <a href="{{ route(auth()->user()->role . '.profile') }}" class="dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>My Profile</span>
                            </a>
                            <div style="border-top: 1px solid var(--gray-200); margin: 8px 0;"></div>
                            <a href="{{ route('logout') }}" class="dropdown-item" style="color: var(--danger);">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-area fade-in my-1 py-0">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        @if(isset($card) && $card->status == '0')
            <div class="card p-4 text-center">
                <div class="alert alert-warning mb-0">
                    ⚠️ Your access card is blocked. Please contact admin.
                </div>
            </div>
        @endif