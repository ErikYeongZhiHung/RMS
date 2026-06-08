<x-app.header title="My Room" />
<?php
$roomNumber = auth()->user()->roomAssignment->room->room_number ?? null;
$entryCard = auth()->user()->entryCard ?? null;
?>
<div class="content-area">
    <div class="data-section">
        {{-- HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">My Room Details</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    View your assigned room information and related details.
                </p>
            </div>
            <div class="section-actions">
                @if($roomNumber != null)
                <a href="{{ route('resident.maintenance') }}" class="btn btn-primary">
                    <i class="fas fa-tools"></i>
                    <span>Maintenance Request</span>
                </a>
                @endif
            </div>
        </div>
        {{-- CONTENT --}}
        <div class="row">
            <div class="col-md-12">
                @if($assignment)
                    <div class="card p-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="info-box">
                                    <h6 class="text-muted">Room Number</h6>
                                    <h5 class="mb-0">{{ $assignment->room->room_number }}</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <h6 class="text-muted">Room Type</h6>
                                    <h5 class="mb-0">{{ ucfirst($assignment->room->type) }}</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <h6 class="text-muted">Capacity</h6>
                                    <h5 class="mb-0">{{ $assignment->room->capacity }} Person</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <h6 class="text-muted">Rent</h6>
                                    <h5 class="mb-0">MYR {{ $assignment->room->monthly_rent }} / <small class="text-secondary">Per Month</small></h5>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="info-box">
                                    <h6 class="text-muted">Assigned Date</h6>
                                    <h5>{{ $assignment->created_at->format('d M Y') }}</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-box">
                                    <h6 class="text-muted">Status</h6>
                                    <span class="status-badge status-online">
                                        Active
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-box">
                                    <h6 class="text-muted">Entry Card</h6>
                                    <span class="status-badge status-online">{{ $entryCard ? 'Available' : 'Not Available' }}</span>
                                    <small class="d-block mt-1 text-secondary">{{ $entryCard ? $entryCard->card_number : '' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card p-4 text-center">
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-circle"></i>
                            No room has been assigned to you yet.
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
<x-app.footer />