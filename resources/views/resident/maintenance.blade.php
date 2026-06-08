<x-app.header title="Maintenance" />
<div class="content-area">
    <div class="data-section">
        {{-- HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">Maintenance Requests</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Submit and track your maintenance issues from one place.
                </p>
            </div>
        </div>
        
        {{-- FORM SECTION --}}
        <div class="card p-3 mb-4">
            @if(isset($card) && $card->status == '1')
            <form method="POST" action="{{ route('resident.maintenance.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Describe Issue</label>
                    <textarea name="description" class="form-control p-4" placeholder="Enter maintenance issue..." rows="5" required></textarea>
                </div>
                <button class="btn btn-primary">
                    Submit Request
                </button>
            </form>
            @else
                <div class="alert alert-warning mb-0">
                    ⚠️ You cannot submit maintenance requests until your access card is unblocked. Please contact admin.
                </div>
            @endif
        </div>
        
        {{-- TABLE SECTION --}}
        <div class="table-container table-responsive" id="dataTable">
            <table class="data-table" id="msdatatable2">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Timeline</th>  {{-- NEW COLUMN --}}
                        <th>Action</th>    {{-- NEW COLUMN --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $key => $req)
                    <tr>
                        <td>
                            <span class="pump-id">
                                MR{{ str_pad($req->id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td>{{ $req->description }}</td>
                        <td>
                            <span class="status-badge
                                @if($req->status == 'pending') status-offline
                                @elseif($req->status == 'in_progress') status-warning
                                @else status-online @endif">
                                @if($req->status == 'pending')
                                    ⏳ Pending
                                @elseif($req->status == 'in_progress')
                                    🔧 In Progress
                                @else
                                    ✅ Completed
                                @endif
                            </span>
                        </td>
                        <td>
                            <span class="revenue-amount">
                                {{ $req->created_at->format('d M Y') }}
                            </span>
                        </td>
                        {{-- NEW: Timeline summary --}}
                        <td>
                            @if($req->repair_completed_at)
                                <span class="status-badge status-online" style="font-size: 11px;">
                                    ✅ Completed on {{ $req->repair_completed_at->format('d M Y') }}
                                </span>
                            @elseif($req->repair_started_at)
                                <span class="status-badge status-warning" style="font-size: 11px;">
                                    🔧 In Progress since {{ $req->repair_started_at->format('d M Y') }}
                                </span>
                            @elseif($req->repairman_assigned_at)
                                <span class="status-badge" style="font-size: 11px;">
                                    👨‍🔧 Assigned on {{ $req->repairman_assigned_at->format('d M Y') }}
                                </span>
                            @else
                                <span class="status-badge status-offline" style="font-size: 11px;">
                                    ⏳ Received on {{ $req->created_at->format('d M Y') }}
                                </span>
                            @endif
                        </td>
                        {{-- NEW: View button --}}
                        <td>
                            <a href="{{ route('resident.maintenance.show', $req->id) }}" 
                               class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View Details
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