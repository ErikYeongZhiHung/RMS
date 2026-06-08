<x-app.header title="Rent History" />
<div class="content-area">
    <div class="data-section">
        {{-- HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">Rent History</h2>
                <p class="text-muted mb-0">
                    View all your rent records (Paid & Unpaid)
                </p>
                {{-- ROOM INFO --}}
                <p class="text-muted mt-1 mb-0" style="font-size:13px;">
                    Room: <strong>{{ $room->room_number ?? '-' }}</strong> |
                    Type: <strong>{{ $room->type ?? '-' }}</strong> |
                    Monthly Rent: <strong>MYR {{ $room->monthly_rent ?? '0.00' }}</strong>
                </p>
            </div>
            <div class="d-flex align-items-center gap-5">
                <div class="text-center">
                    <div class="section-title">Total Rent</div>
                    <div class="status-badge status-warning">MYR {{ number_format($totalRent ?? 0, 2) }}</div>
                </div>
                <div class="text-center">
                    <div class="section-title">Total Paid</div>
                    <div class="status-badge status-online">MYR {{ number_format($paidTotal ?? 0, 2) }}</div>
                </div>
                <div class="text-center">
                    <div class="section-title">Remaining</div>
                    <div class="status-badge status-offline">MYR {{ number_format($unpaidTotal ?? 0, 2) }}</div>
                </div>
            </div>
        </div>
    
        {{-- FILTER CARD --}}
        <form method="GET" class="card p-3 mb-3 shadow-sm border-0">
            <div class="row g-2">
                <h2 class="section-title">Filter</h2>
                {{-- STATUS --}}
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">All</option>
                        <option value="paid" {{ request('status')=='paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ request('status')=='unpaid' ? 'selected' : '' }}>Unpaid</option>
                    </select>
                </div>
                {{-- START --}}
                <div class="col-md-3">
                    <label class="form-label">Start Month</label>
                    <input type="text" name="start_date" class="form-control datepicker"
                        value="{{ request('start_date') }}">
                </div>
                {{-- END --}}
                <div class="col-md-3">
                    <label class="form-label">End Month</label>
                    <input type="text" name="end_date" class="form-control datepicker"
                        value="{{ request('end_date') }}">
                </div>
                {{-- BUTTON --}}
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100 text-center justify-content-center" style="padding: 12px;">
                        <i class="fas fa-filter me-1"></i> Apply Filter
                    </button>
                    <a href="{{ route('resident.rent.history') }}" class="btn btn-secondary ms-2" style="padding: 12px;">
                        <i class="fas fa-sync-alt"></i> Reset
                    </a>
                </div>
            </div>
        </form>
        {{-- TABLE --}}
        <div class="table-container table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Room</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Paid At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rents as $rent)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($rent->month)->format('M Y') }}
                            </td>
                            <td>
                                {{ $room->room_number ?? '-' }}
                            </td>
                            <td>
                                MYR {{ number_format($rent->amount ?? 0, 2) }}
                            </td>
                            <td>
                                <span class="status-badge 
                                    {{ $rent->status == 'paid' ? 'status-online' : 'status-offline' }}">
                                    {{ ucfirst($rent->status) }}
                                </span>
                            </td>
                            <td>
                                @if($rent->paid_at)
                                    {{ \Carbon\Carbon::parse($rent->paid_at)->format('d M Y') }}
                                @else
                                    <span class="text-muted">Not Paid</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No records found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($rents, 'links'))
            <div class="mt-3 ms_pagination">
                {{ $rents->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
<x-app.footer />