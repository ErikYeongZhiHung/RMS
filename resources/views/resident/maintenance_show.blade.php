<x-app.header title="Maintenance Request Details" />
<div class="content-area">
    <div class="data-section p-4">
        {{-- HEADER --}}
        <div class="section-header mb-3">
            <div>
                <h2 class="section-title">Maintenance Request #MR{{ str_pad($maintenance->id, 3, '0', STR_PAD_LEFT) }}</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Track your maintenance request status and timeline.
                </p>
            </div>
            <div>
                <a href="{{ route('resident.maintenance') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Requests
                </a>
            </div>
        </div>

        {{-- REQUEST DETAILS CARD --}}
        <div class="row">
            <div class="col-md-8">
                <div class="card p-4 mb-4">
                    <h5 class="mb-3">Issue Description</h5>
                    <div class="alert alert-warning p-3">
                        <p class="mb-0" style="font-size: 15px;">
                            {{ $maintenance->description }}
                        </p>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Current Status</h6>
                            <span class="status-badge
                                @if($maintenance->status == 'pending') status-offline
                                @elseif($maintenance->status == 'in_progress') status-warning
                                @else status-online @endif"
                                style="font-size: 14px; padding: 6px 12px;">
                                @if($maintenance->status == 'pending')
                                    ⏳ Pending
                                @elseif($maintenance->status == 'in_progress')
                                    🔧 In Progress
                                @else
                                    ✅ Completed
                                @endif
                            </span>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Date Submitted</h6>
                            <p class="mb-0">{{ $maintenance->created_at->format('d M Y - h:i A') }}</p>
                        </div>
                    </div>
                    
                    @if($maintenance->timeline_notes && $maintenance->status == 'completed')
                    <hr>
                    <div class="mt-3">
                        <h6 class="text-muted">Completion Notes</h6>
                        <p class="mb-0">{{ $maintenance->timeline_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card p-4 mb-4">
                    <h6 class="section-title mb-3">Request Information</h6>
                    <div class="mb-3">
                        <small class="text-muted">Request ID</small>
                        <p class="mb-0"><strong>#MR{{ str_pad($maintenance->id, 3, '0', STR_PAD_LEFT) }}</strong></p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Room Number</small>
                        <p class="mb-0">
                            <span class="status-badge status-online">
                                {{ $maintenance->user->roomAssignment->room->room_number ?? 'Not Assigned' }}
                            </span>
                        </p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Last Updated</small>
                        <p class="mb-0">{{ $maintenance->updated_at->format('d M Y - h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TIMELINE SECTION (Resident can see this) --}}
        <div class="card p-4">
            <h5 class="mb-4">
                <i class="fas fa-clock text-primary me-2"></i> 
                Request Timeline
            </h5>
            <p class="text-muted mb-4">
                Here's the progress of your maintenance request. You'll be notified when the status changes.
            </p>
            
            <div class="timeline-container">
                @foreach($timelineSteps as $step)
                <div class="timeline-item mb-4">
                    <div class="d-flex align-items-start">
                        {{-- Icon --}}
                        <div class="timeline-icon me-3">
                            @if($step['status'] == 'completed')
                                <div class="rounded-circle bg-success p-2" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas {{ $step['icon'] }} fa-lg text-white"></i>
                                </div>
                            @elseif($step['status'] == 'in_progress')
                                <div class="rounded-circle bg-warning p-2" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas {{ $step['icon'] }} fa-lg text-white"></i>
                                </div>
                            @else
                                <div class="rounded-circle bg-secondary p-2" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; opacity: 0.5;">
                                    <i class="fas {{ $step['icon'] }} fa-lg text-white"></i>
                                </div>
                            @endif
                        </div>
                        
                        {{-- Content --}}
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="mb-1 {{ $step['status'] == 'completed' ? 'text-success' : ($step['status'] == 'in_progress' ? 'text-warning' : 'text-muted') }}">
                                    {{ $step['title'] }}
                                    @if($step['status'] == 'completed')
                                        <i class="fas fa-check-circle text-success ms-2"></i>
                                    @elseif($step['status'] == 'in_progress')
                                        <i class="fas fa-spinner fa-pulse text-warning ms-2"></i>
                                    @endif
                                </h6>
                                @if($step['date'])
                                    <small class="text-muted">{{ $step['date']->format('d M Y - h:i A') }}</small>
                                @endif
                            </div>
                            <p class="text-muted small mb-0">{{ $step['description'] }}</p>
                            @if(!$step['date'] && $step['status'] == 'pending')
                                <span class="badge bg-secondary mt-1">Waiting</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                @if(!$loop->last)
                    <div class="timeline-connector ms-4 mb-2" style="border-left: 2px dashed #dee2e6; height: 20px; margin-left: 20px;"></div>
                @endif
                @endforeach
            </div>
            
            {{-- Estimated completion message --}}
            @if($maintenance->status == 'in_progress' && !$maintenance->repair_completed_at)
            <div class="alert alert-info mt-4 mb-0">
                <i class="fas fa-info-circle me-2"></i>
                Your request is currently being processed. You will be notified once the repair is completed.
            </div>
            @elseif($maintenance->status == 'completed')
            <div class="alert alert-success mt-4 mb-0">
                <i class="fas fa-check-circle me-2"></i>
                Your maintenance request has been completed. If you face any issues, please submit a new request.
            </div>
            @elseif($maintenance->status == 'pending')
            <div class="alert alert-secondary mt-4 mb-0">
                <i class="fas fa-clock me-2"></i>
                Your request is pending. Our team will review it and assign a repairman soon.
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.timeline-container {
    position: relative;
}
.timeline-item {
    position: relative;
}
.timeline-icon {
    position: relative;
    z-index: 2;
}
.timeline-connector {
    position: relative;
    left: 22px;
    top: -10px;
}
.card {
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.status-badge {
    display: inline-flex;
    align-items: center;
    border-radius: 20px;
    font-weight: 500;
}
</style>
<x-app.footer />