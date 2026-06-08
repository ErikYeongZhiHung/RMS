<x-app.header title="My Rent" />
<div class="content-area">
    <div class="data-section">
        {{-- ROOM INFO HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">My Rent Details</h2>
                <p class="text-muted mb-0">
                    Room: <strong>{{ $room->room_number ?? '-' }}</strong> |
                    Type: <strong>{{ $room->type ?? '-' }}</strong> |
                    Monthly Rent: <strong>MYR {{ $room->monthly_rent ?? 0 }}</strong>
                </p>
            </div>
        </div>
        {{-- TABLE --}}
        <div class="table-container table-responsive">
            <table class="data-table" id="msdatatable">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Room</th>
                        <th>Rent</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rents as $rent)
                        <tr>
                            <td>{{ date('d M Y', strtotime($rent['month'])) }}</td>
                            <td>{{ $rent['room_number'] }}</td>
                            <td>MYR {{ $rent['amount'] }}</td>
                            <td>
                                <span
                                    class="status-badge {{ $rent['status'] == 'paid' ? 'status-online' : 'status-offline' }}">
                                    {{ ucfirst($rent['status']) }}
                                </span>
                            </td>
                            <td>
                                @if($rent['status'] == 'unpaid')
                                    <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#payModal{{ $rent['month'] }}">
                                        Pay Now
                                    </button>
                                @else
                                    <span class="text-success">Paid</span>
                                @endif
                            </td>
                        </tr>
                        <div class="modal fade" id="payModal{{ $rent['month'] }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5>Payment Method</h5>
                                    </div>
                                    <div class="modal-body text-center">
                                        <p class="text-muted mb-3" style="font-size:14px;">
                                            Please select your preferred payment method to continue. All payments are securely processed.
                                        </p>
                                        {{-- PAYMENT --}}
                                        <form method="POST" action="{{ route('resident.rent.stripe.session') }}">
                                            @csrf
                                            <input type="hidden" name="month" value="{{ $rent['month'] }}">
                                            <button class="btn btn-primary w-100 mb-2 p-3 text-center justify-content-center"><i class="fas fa-credit-card me-2"></i>Credit Card</button>
                                            <button class="btn btn-success w-100 mb-2 p-3 text-center justify-content-center"><i class="fas fa-credit-card me-2"></i>Debit Card</button>
                                        </form>
                                        {{-- TNG (QR REQUIRED) --}}
                                        <!-- <form method="POST" action="{{ route('resident.rent.tng.session') }}">
                                            @csrf
                                            <input type="hidden" name="month" value="{{ $rent['month'] }}">
                                            <button class="btn btn-warning w-100 mb-2 p-3 text-center justify-content-center">
                                                <i class="fas fa-qrcode me-2"></i>Touch ’n Go (QR Payment Required)
                                            </button>
                                        </form> -->
                                        {{-- PAYPAL (removed UI but kept for reference) --}}
                                        <!--
                                        <form method="POST" action="{{ route('resident.rent.paypal.create') }}">
                                            @csrf
                                            <input type="hidden" name="month" value="{{ $rent['month'] }}">

                                            <button class="btn btn-warning w-100 p-3 text-center justify-content-center">
                                                Pay with PayPal
                                            </button>
                                        </form>
                                        -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if (!empty($rents))
             <div class="mt-3 ms_pagination">
                {{ $rents->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
<x-app.footer />