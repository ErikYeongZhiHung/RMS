<x-app.header title="Maintenance Expenditure Report" />
<div class="content-area">
    <div class="data-section">
        {{-- HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">Maintenance Expenditure</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Track all expenses related to maintenance repairs.
                </p>
            </div>
            <div>
                <a href="{{ route('admin.maintenance.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Requests
                </a>
            </div>
        </div>
        
        {{-- SUMMARY CARDS --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6 class="card-title">Total Expenses</h6>
                        <h3>MYR {{ number_format($totalExpenses, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6 class="card-title">Total Transactions</h6>
                        <h3>{{ $expenses->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- FILTERS --}}
        <div class="card p-3 mb-4">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-3">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label>Expense Type</label>
                    <select name="expense_type" class="form-control">
                        <option value="">All Types</option>
                        <option value="repairman_fee" {{ request('expense_type') == 'repairman_fee' ? 'selected' : '' }}>Repairman Fee</option>
                        <option value="spare_part" {{ request('expense_type') == 'spare_part' ? 'selected' : '' }}>Spare Part</option>
                        <option value="transport" {{ request('expense_type') == 'transport' ? 'selected' : '' }}>Transport</option>
                        <option value="other" {{ request('expense_type') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary w-100">Apply Filter</button>
                </div>
            </form>
        </div>
        
        {{-- EXPENSE BY TYPE CHART (Optional) --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card p-3">
                    <h6>Expenses by Type</h6>
                    <table class="table table-sm">
                        @foreach($expenseByType as $type)
                        <tr>
                            <td>
                                @if($type->expense_type == 'repairman_fee') 👨‍🔧 Repairman
                                @elseif($type->expense_type == 'spare_part') 🔧 Spare Part
                                @elseif($type->expense_type == 'transport') 🚗 Transport
                                @else 📦 Other @endif
                            </td>
                            <td class="text-end">MYR {{ number_format($type->total, 2) }}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
        
        {{-- EXPENSES TABLE --}}
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Request ID</th>
                        <th>Issue</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Vendor</th>
                        <th>Amount</th>
                        <th>Added By</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $expense->expense_date->format('d M Y') }}</td>
                        <td>#{{ $expense->maintenance_id }}</td>
                        <td>{{ Str::limit($expense->maintenance->description, 50) }}</td>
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
                            <a href="{{ route('admin.maintenance.show', $expense->maintenance_id) }}" class="btn btn-sm btn-info">
                                View Request
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">No expenses recorded</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $expenses->appends(request()->query())->links() }}
        </div>
    </div>
</div>
<x-app.footer />