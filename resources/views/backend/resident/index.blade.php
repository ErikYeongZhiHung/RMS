<x-app.header title="All Resident Lists" />
<!-- Content Area -->
<div class="content-area fade-in d-flex align-items-center">
    <div class="w-100">
        <div class="data-section">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Resident List</h2>
                    <p class="text-muted mb-0" style="font-size: 13px;">
                        Overview of all registered resident members.
                    </p>
                </div>
                <div class="section-actions">
                    <a href="{{route('admin.residents.assign.view')}}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        <span>Assign Room</span>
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
                            <!-- <th>Entry Card</th> -->
                            <th style="max-width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($residents as $key => $resident)
                            <tr>
                                <td>
                                    <span class="pump-id">
                                        SR{{ str_pad($resident->id, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>{{ $resident->first_name }} {{ $resident->last_name }}</td>
                                <td>{{ $resident->email }}</td>
                                <td>
                                    <span class="status-badge {{ $resident->status ? 'status-online' : 'status-offline' }}">
                                        {{ $resident->status ? 'Active' : 'Deactivate' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="revenue-amount">
                                        {{ $resident->created_at->format('d M Y') }}
                                    </span>
                                </td>
                                <!-- <td>
                                    @if($resident->entryCard)
                                        <span class="status-badge {{ $resident->entryCard->status ? 'status-online' : 'status-offline' }}">
                                            {{ $resident->entryCard->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    @else
                                        <span class="text-muted">No Card</span>
                                    @endif
                                </td> -->
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-outline"
                                            onclick="toggleDropdown('actionDropdown{{ $resident->id }}')"
                                            style="padding: 6px 12px; font-size: 12px;">
                                            <span>Actions</span>
                                            <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                                        </button>
                                        <div class="dropdown-menu" id="actionDropdown{{ $resident->id }}">
                                            <!-- <a href="#" class="dropdown-item">
                                                <i class="fas fa-eye"></i>
                                                <span>{{ $resident->status ? 'Deactivate' : 'Active' }}</span>
                                            </a> -->
                                            <!-- <a href="#" class="dropdown-item">
                                                <i class="fas fa-edit"></i>
                                                <span>Edit</span>
                                            </a> -->
                                            <div style="border-top: 1px solid var(--gray-200); margin: 8px 0;">
                                            </div>
                                            <form action="{{route('admin.residents.delete', $resident->id)}}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this resident member?')">
                                                @csrf
                                                <button type="submit" class="dropdown-item" style="color: var(--danger);">
                                                    <i class="fas fa-trash"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.residents.details', $resident->id) }}"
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
</div>
<x-app.footer />