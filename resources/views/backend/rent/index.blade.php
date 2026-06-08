<x-app.header title="Rent Management" />
<div class="content-area">
    <div class="data-section">
        <div class="section-header">
            <div>
                <h2 class="section-title">Rent Payments</h2>
                <p class="text-muted mb-0">Track all resident rent payments</p>
            </div>
        </div>
        <div class="table-container table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Resident</th>
                        <th>Month</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rents as $rent)
                        <tr>
                            <td>{{ $rent->user->first_name }} {{ $rent->user->last_name }}</td>
                            <td>{{ date('F, Y', strtotime($rent->month)) }}</td>
                            <td>{{ $rent->amount }}</td>
                            <td>
                                <span class="status-badge {{ $rent->status == 'paid' ? 'status-online' : 'status-offline' }}">
                                    {{ ucfirst($rent->status) }}
                                </span>
                            </td>
                            <td>
                                <!-- @if($rent->status != 'paid')
                                    <form method="POST" action="{{ route('admin.rent.pay', $rent->id) }}">
                                        @csrf
                                        <button class="btn btn-success btn-sm">Mark Paid</button>
                                    </form>
                                @else
                                    <span class="text-success">Completed</span>
                                @endif -->
                                <span class="text-success">Completed</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<x-app.footer />