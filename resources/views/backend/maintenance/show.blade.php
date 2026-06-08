<x-app.header title="Maintenance Detail" />
<div class="content-area">
    <div class="back-to-page mb-4">
        <a href="{{ route('admin.maintenance.index') }}" class="btn btn-dark">
            <i class="fas fa-arrow-left"></i> Back 
        </a>
    </div>
    <div class="data-section">
        {{-- HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">Maintenance Request Details</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Complete information about this maintenance request.
                </p>
            </div>
            <div>
                <a href="{{ route('admin.maintenance.expenditure') }}" class="btn btn-info">
                    <i class="fas fa-chart-line"></i> Expenditure Report
                </a>
            </div>
        </div>
        
        {{-- TABS --}}
        <ul class="nav nav-tabs mt-3 px-3" id="maintenanceTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">
                    Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="timeline-tab" data-bs-toggle="tab" data-bs-target="#timeline" type="button" role="tab">
                    Timeline
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="expenses-tab" data-bs-toggle="tab" data-bs-target="#expenses" type="button" role="tab">
                    Expenses (Total: MYR {{ number_format($totalExpense, 2) }})
                </button>
            </li>
        </ul>
        
        {{-- TAB CONTENT --}}
        <div class="tab-content p-3">
            {{-- TAB 1: Details --}}
            <div class="tab-pane fade show active" id="details" role="tabpanel">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card p-4">
                            <div class="mb-3">
                                <h6 class="text-muted">Issue Description</h6>
                                <p class="mb-0 alert alert-warning" style="font-size:15px;">
                                    {{ $maintenance->description }}
                                </p>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted">Status</h6>
                                    <span class="status-badge
                                        @if($maintenance->status == 'pending') status-offline
                                        @elseif($maintenance->status == 'in_progress') status-warning
                                        @else status-online @endif">
                                        {{ $maintenance->status == 'in_progress' ? 'In Progress' : ucfirst($maintenance->status) }}
                                    </span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted">Date Submitted</h6>
                                    <p class="mb-0">{{ $maintenance->created_at->format('d M Y - h:i A') }}</p>
                                </div>
                            </div>
                            
                            {{-- Timeline Notes --}}
                            @if($maintenance->timeline_notes)
                            <hr>
                            <div class="mb-3">
                                <h6 class="text-muted">Timeline Notes</h6>
                                <p class="mb-0">{{ $maintenance->timeline_notes }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card p-4">
                            <h6 class="section-title mb-3">Resident Info</h6>
                            <div class="mb-3">
                                <small class="text-muted">Name</small>
                                <p class="mb-0">{{ $maintenance->user->first_name }} {{ $maintenance->user->last_name }}</p>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted">Email</small>
                                <p class="mb-0">{{ $maintenance->user->email }}</p>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted">Room Number</small>
                                <p class="mb-0">
                                    <span class="status-badge status-online">
                                        {{ $maintenance->user->roomAssignment->room->room_number ?? 'Not Assigned' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        
                        {{-- Quick Update Box --}}
                        <div class="card p-4 mt-3">
                            <h6 class="section-title mb-3">Quick Update</h6>
                            <form method="POST" action="{{ route('admin.maintenance.status', $maintenance->id) }}">
                                @csrf
                                <select name="status" class="form-control mb-2">
                                    <option value="pending" {{ $maintenance->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $maintenance->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ $maintenance->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                <button class="btn btn-primary w-100 p-3 justify-content-center">
                                    Update Status
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- TAB 2: Timeline --}}
            <div class="tab-pane fade" id="timeline" role="tabpanel">
                <div class="card p-4">
                    <h5 class="mb-4">Repair Timeline</h5>
                    
                    {{-- Timeline Steps --}}
                    <div class="timeline-steps">
                        @foreach($timelineSteps as $step)
                        <div class="timeline-step mb-4">
                            <div class="d-flex align-items-center">
                                <div class="timeline-icon me-3">
                                    @if($step['status'] == 'completed')
                                        <i class="fas {{ $step['icon'] }} fa-2x text-success"></i>
                                    @elseif($step['status'] == 'in_progress')
                                        <i class="fas {{ $step['icon'] }} fa-2x text-warning"></i>
                                    @else
                                        <i class="fas {{ $step['icon'] }} fa-2x text-muted"></i>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $step['title'] }}</h6>
                                    @if($step['date'])
                                        <small class="text-muted">{{ $step['date']->format('d M Y - h:i A') }}</small>
                                    @else
                                        <small class="text-muted">Not yet started</small>
                                    @endif
                                </div>
                                @if($step['status'] == 'completed')
                                    <i class="fas fa-check-circle text-success ms-auto"></i>
                                @endif
                            </div>
                        </div>
                        @if(!$loop->last)
                            <hr class="my-2">
                        @endif
                        @endforeach
                    </div>
                    
                    {{-- Manual Timeline Update Form --}}
                    <hr class="mt-4">
                    <h6 class="mt-3">Manual Timeline Update</h6>
                    <form method="POST" action="{{ route('admin.maintenance.timeline', $maintenance->id) }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label>Repairman Assigned</label>
                                <input type="text" name="repairman_assigned_at" 
                                    class="form-control datepicker" value="{{ $maintenance->repairman_assigned_at ? $maintenance->repairman_assigned_at->format('Y-m-d') : date('Y-m-d') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>Repair Started</label>
                                <input type="text" name="repair_started_at" 
                                    class="form-control datepicker" value="{{ $maintenance->repair_started_at ? $maintenance->repair_started_at->format('Y-m-d') : date('Y-m-d') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>Repair Completed</label>
                                <input type="text" name="repair_completed_at" 
                                    class="form-control datepicker" value="{{ $maintenance->repair_completed_at ? $maintenance->repair_completed_at->format('Y-m-d') : date('Y-m-d') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>&nbsp;</label>
                                <button class="btn btn-primary w-100">Update Timeline</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label>Notes</label>
                                <textarea name="timeline_notes" class="form-control py-3" rows="4">{{ $maintenance->timeline_notes }}</textarea>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            {{-- TAB 3: Expenses --}}
            <div class="tab-pane fade" id="expenses" role="tabpanel">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card p-4">
                            <h5 class="mb-3">Expense List</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Description</th>
                                            <th>Vendor</th>
                                            <th>Amount</th>
                                            <th>Added By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($maintenance->expenses as $expense)
                                        <tr>
                                            <td>{{ $expense->expense_date->format('d M Y') }}</td>
                                            <td>
                                                @if($expense->expense_type == 'repairman_fee') 👨‍🔧 Repairman
                                                @elseif($expense->expense_type == 'spare_part') 🔧 Spare Part
                                                @elseif($expense->expense_type == 'transport') 🚗 Transport
                                                @else 📦 Other @endif
                                            </td>
                                            <td>{{ $expense->description }}</td>
                                            <td>{{ $expense->vendor_name ?? '-' }}</td>
                                            <td class="text-end">MYR {{ number_format($expense->amount, 2) }}</td>
                                            <td>{{ $expense->addedBy->first_name ?? '' }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.maintenance.expense.delete', [$maintenance->id, $expense->id]) }}" onsubmit="return confirm('Delete this expense?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="7" class="text-center">No expenses recorded</td></tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-active">
                                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                            <td class="text-end"><strong>MYR {{ number_format($totalExpense, 2) }}</strong></td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Add Expense Form --}}
                    <div class="col-md-4">
                        <div class="card p-4">
                            <h6 class="section-title mb-3">Add Expense</h6>
                            <form method="POST" action="{{ route('admin.maintenance.expense.add', $maintenance->id) }}">
                                @csrf
                                <div class="mb-2">
                                    <label>Expense Type</label>
                                    <select name="expense_type" class="form-control" required>
                                        <option value="repairman_fee">Repairman Fee</option>
                                        <option value="spare_part">Spare Part</option>
                                        <option value="transport">Transport</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label>Description</label>
                                    <input type="text" name="description" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label>Amount (MYR)</label>
                                    <input type="number" step="0.01" name="amount" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label>Expense Date</label>
                                    <input type="text" name="expense_date" class="form-control datepicker" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="mb-2">
                                    <label>Vendor Name (Optional)</label>
                                    <input type="text" name="vendor_name" class="form-control">
                                </div>
                                <div class="mb-2">
                                    <label>Notes (Optional)</label>
                                    <textarea name="notes" class="form-control" rows="2"></textarea>
                                </div>
                                <button class="btn btn-success w-100">Add Expense</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-step {
    transition: all 0.3s;
}
.timeline-icon {
    width: 50px;
    text-align: center;
}
</style>
<x-app.footer />