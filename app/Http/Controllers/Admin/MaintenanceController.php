<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maintenance;
use App\Models\MaintenanceExpense;
use App\Models\User;
use App\Models\Notification;

class MaintenanceController extends Controller
{
    // INDEX - with timeline filter option
    public function adminIndex(Request $request)
    {
    
  $query = Maintenance::with('user')
    ->whereHas('user')
    ->latest();
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        // NEW: Filter by timeline status
        if ($request->timeline_filter) {
            switch ($request->timeline_filter) {
                case 'repairman_not_assigned':
                    $query->whereNull('repairman_assigned_at');
                    break;
                case 'repair_not_started':
                    $query->whereNotNull('repairman_assigned_at')
                          ->whereNull('repair_started_at');
                    break;
                case 'repair_in_progress':
                    $query->whereNotNull('repair_started_at')
                          ->whereNull('repair_completed_at');
                    break;
                case 'completed':
                    $query->whereNotNull('repair_completed_at');
                    break;
            }
        }
        
        $requests = $query->get();
        return view('backend.maintenance.index', compact('requests'));
    }

    // SHOW - with timeline and expenses
    public function show($id)
    {
        $maintenance = Maintenance::with(['user', 'expenses.addedBy'])->findOrFail($id);
        $totalExpense = $maintenance->total_expense;
        
        // Get timeline steps
        $timelineSteps = $this->getTimelineSteps($maintenance);
        
        return view('backend.maintenance.show', compact('maintenance', 'totalExpense', 'timelineSteps'));
    }

    // UPDATE STATUS - with timeline auto-update
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $maintenance = Maintenance::findOrFail($id);
        
        // Auto-update timeline based on status
        $updates = ['status' => $request->status];
        
        if ($request->status == 'in_progress' && !$maintenance->repairman_assigned_at) {
            $updates['repairman_assigned_at'] = now();
        }
        
        if ($request->status == 'completed' && !$maintenance->repair_completed_at) {
            $updates['repair_completed_at'] = now();
        }
        
        $maintenance->update($updates);
        
        // Notify resident
        Notification::create([
            'user_id' => $maintenance->user_id,
            'title' => $maintenance->description,
            'type' => 'maintenance_update',
            'ref_id' => $maintenance->id,
            'message' => 'Your maintenance request is now ' . str_replace('_', ' ', $request->status),
            'link' => route('admin.maintenance.show', $maintenance->id)
        ]);
        
        return back()->with('success', 'Status updated successfully');
    }

    // NEW: Update timeline manually
    public function updateTimeline(Request $request, $id)
    {
        $request->validate([
            'repairman_assigned_at' => 'nullable|date',
            'repair_started_at' => 'nullable|date',
            'repair_completed_at' => 'nullable|date',
            'timeline_notes' => 'nullable|string'
        ]);

        $maintenance = Maintenance::findOrFail($id);
        $maintenance->update($request->only([
            'repairman_assigned_at',
            'repair_started_at', 
            'repair_completed_at',
            'timeline_notes'
        ]));
        
        return back()->with('success', 'Timeline updated successfully');
    }

    // NEW: Add expense
    public function addExpense(Request $request, $id)
    {
        $request->validate([
            'expense_type' => 'required|in:repairman_fee,spare_part,transport,other',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'vendor_name' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $expense = MaintenanceExpense::create([
            'maintenance_id' => $id,
            'expense_type' => $request->expense_type,
            'description' => $request->description,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'vendor_name' => $request->vendor_name,
            'notes' => $request->notes,
            'added_by' => auth()->id()
        ]);

        return back()->with('success', 'Expense added successfully');
    }

    // NEW: Delete expense
    public function deleteExpense($maintenanceId, $expenseId)
    {
        $expense = MaintenanceExpense::where('maintenance_id', $maintenanceId)
                    ->where('id', $expenseId)
                    ->firstOrFail();
        $expense->delete();
        
        return back()->with('success', 'Expense deleted successfully');
    }

    // NEW: Expenditure tab view
    public function expenditureIndex(Request $request)
    {
        $query = MaintenanceExpense::with(['maintenance', 'addedBy']);
        
        // Filter by date range
        if ($request->from_date) {
            $query->whereDate('expense_date', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('expense_date', '<=', $request->to_date);
        }
        
        // Filter by expense type
        if ($request->expense_type) {
            $query->where('expense_type', $request->expense_type);
        }
        
        $expenses = $query->latest('expense_date')->paginate(20);
        
        // Calculate totals
        $totalExpenses = $query->sum('amount');
        $expenseByType = MaintenanceExpense::selectRaw('expense_type, SUM(amount) as total')
                            ->groupBy('expense_type')
                            ->get();
        
        return view('backend.maintenance.expenditure', compact('expenses', 'totalExpenses', 'expenseByType'));
    }

    private function getTimelineSteps($maintenance)
    {
        return [
            [
                'title' => 'Request Received',
                'status' => $maintenance->request_received_at ? 'completed' : 'pending',
                'date' => $maintenance->request_received_at,
                'icon' => 'fa-inbox'
            ],
            [
                'title' => 'Repairman Assigned',
                'status' => $maintenance->repairman_assigned_at ? 'completed' : 
                           ($maintenance->status == 'in_progress' ? 'in_progress' : 'pending'),
                'date' => $maintenance->repairman_assigned_at,
                'icon' => 'fa-user-cog'
            ],
            [
                'title' => 'Repair Started',
                'status' => $maintenance->repair_started_at ? 'completed' :
                           ($maintenance->repairman_assigned_at ? 'in_progress' : 'pending'),
                'date' => $maintenance->repair_started_at,
                'icon' => 'fa-tools'
            ],
            [
                'title' => 'Repair Completed',
                'status' => $maintenance->repair_completed_at ? 'completed' : 'pending',
                'date' => $maintenance->repair_completed_at,
                'icon' => 'fa-check-circle'
            ],
        ];
    }
}