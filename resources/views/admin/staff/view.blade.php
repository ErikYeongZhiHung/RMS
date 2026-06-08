<x-app.header title="All Staff Lists" />
<!-- Content Area -->
<div class="content-area fade-in d-flex align-items-center">
    <div class="w-100">
        <div class="data-section">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Staff List</h2>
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
            <div class="table-container table-responsive"  id="dataTable">
                <table class="data-table" id="msdatatable">
                    <thead>
                        <tr>
                            <th>SR #</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Register Date</th>
                            <th>Actions</th>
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
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-outline"
                                            onclick="toggleDropdown('actionDropdown{{ $staff->id }}')"
                                            style="padding: 6px 12px; font-size: 12px;">
                                            <span>Actions</span>
                                            <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                                        </button>
                                        <div class="dropdown-menu" id="actionDropdown{{ $staff->id }}">
                                            <a href="{{ route('admin.staff.status', $staff->id) }}" class="dropdown-item">
                                                <i class="fas fa-eye"></i>
                                                <span>{{ $staff->status ? 'Deactivate' : 'Active' }}</span>
                                            </a>
                                            <a href="{{ route('admin.staff.edit', $staff->id) }}" class="dropdown-item">
                                                <i class="fas fa-edit"></i>
                                                <span>Edit</span>
                                            </a>
                                            <div style="border-top: 1px solid var(--gray-200); margin: 8px 0;">
                                            </div>
                                            <form action="{{ route('admin.staff.delete', $staff->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this staff member?')">
                                                @csrf
                                                <button type="submit" class="dropdown-item" style="color: var(--danger);">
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