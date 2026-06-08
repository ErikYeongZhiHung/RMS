<x-app.header title="Maintenance Requests" />
<div class="content-area">
    <div class="data-section">
        {{-- HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">Maintenance Requests</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Manage all resident maintenance issues and update their status.
                </p>
            </div>
            @if(request('status'))
                <div class="mb-2">
                    <span class="status-badge @if(request('status') == 'pending') status-offline
                                    @elseif(request('status') == 'in_progress') status-warning
                                    @else status-online @endif">
                        Filter: {{ ucfirst(str_replace('_',' ', request('status'))) }}
                    </span>
                </div>
            @endif
            {{-- FILTERS --}}
            <div class="section-actions">
                <form method="GET" action="{{ route('admin.maintenance.index') }}"
                    class="d-flex align-items-center gap-2">
                    <label>Status:</label>
                    <select name="status" onchange="this.form.submit()" class="form-control">
                        <option value="">All Requests</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    
                    {{-- NEW: Timeline Filter --}}
                    <label class="ms-2">Timeline:</label>
                    <select name="timeline_filter" onchange="this.form.submit()" class="form-control">
                        <option value="">All Stages</option>
                        <option value="repairman_not_assigned" {{ request('timeline_filter') == 'repairman_not_assigned' ? 'selected' : '' }}>Repairman Not Assigned</option>
                        <option value="repair_not_started" {{ request('timeline_filter') == 'repair_not_started' ? 'selected' : '' }}>Assigned - Not Started</option>
                        <option value="repair_in_progress" {{ request('timeline_filter') == 'repair_in_progress' ? 'selected' : '' }}>Repair In Progress</option>
                        <option value="completed" {{ request('timeline_filter') == 'completed' ? 'selected' : '' }}>Repair Completed</option>
                    </select>
                    
                    <a href="{{ route('admin.maintenance.expenditure') }}" class="btn btn-info ms-2">
                        <i class="fas fa-chart-line"></i> Expenditure Report
                    </a>
                </form>
            </div>
        </div>
        
        {{-- TABLE --}}
        <div class="table-container table-responsive" id="dataTable">
            <table class="data-table" id="msdatatable">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Issue</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Timeline Stage</th>  {{-- NEW COLUMN --}}
                        <th style="max-width:250px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $key => $req)
                    <tr>
                        <td>
                            
                            <span class="status-badge status-online">
                                {{ $req->user->roomAssignment->room->room_number ?? 'N/A' }}
                            </span>
                        </td>
                        <td> {{ $req->description }} </td>
                        <td>
                            <span class="status-badge
                                    @if($req->status == 'pending') status-offline
                                    @elseif($req->status == 'in_progress') status-warning
                                    @else status-online @endif">
                                {{ $req->status == 'in_progress' ? 'In Progress' : ucfirst($req->status) }}
                            </span>
                        </td>
                        <td> {{ $req->created_at->format('d M Y') }} </td>
                        <td>  {{-- NEW: Timeline stage display --}}
                            @if($req->repair_completed_at)
                                <span class="status-badge status-online">✅ Completed</span>
                            @elseif($req->repair_started_at)
                                <span class="status-badge status-warning">🔧 In Progress</span>
                            @elseif($req->repairman_assigned_at)
                                <span class="status-badge">👨‍🔧 Assigned</span>
                            @else
                                <span class="status-badge status-offline">⏳ Received</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.maintenance.status', $req->id) }}"
                                class="d-flex align-items-center gap-2">
                                @csrf
                                <select name="status" class="form-control form-control-sm">
                                    <option value="pending" {{ $req->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $req->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ $req->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                <button class="btn btn-primary btn-sm">Update</button>
                                <a href="{{ route('admin.maintenance.show', $req->id) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<x-app.footer />