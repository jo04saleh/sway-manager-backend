<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['event.client']);

        if ($request->user()->role !== 'owner') {
            $query->where('branch_id', $request->user()->branch_id);
        } elseif ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id'    => 'required|exists:branches,id',
            'event_id'     => 'nullable|exists:events,id',
            'type'         => 'required|string|max:100',
            'amount'       => 'required|numeric|min:0.01',
            'note'         => 'nullable|string',
            'expense_date' => 'nullable|date',
        ]);

        $this->authorizeBranch($request, $request->branch_id);

        $expense = Expense::create([
            'branch_id'    => $request->branch_id,
            'event_id'     => $request->event_id,
            'type'         => $request->type,
            'amount'       => $request->amount,
            'note'         => $request->note,
            'expense_date' => $request->expense_date ?? now()->toDateString(),
        ]);

        return response()->json($expense, 201);
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorizeBranch($request, $expense->branch_id);

        $request->validate([
            'type'         => 'sometimes|string|max:100',
            'amount'       => 'sometimes|numeric|min:0.01',
            'note'         => 'nullable|string',
            'expense_date' => 'nullable|date',
        ]);

        $expense->update($request->all());
        return response()->json($expense);
    }

    public function destroy(Request $request, Expense $expense)
    {
        $this->authorizeBranch($request, $expense->branch_id);
        $expense->delete();
        return response()->json(['message' => 'تم حذف المصروف']);
    }

    private function authorizeBranch(Request $request, $branchId)
    {
        $user = $request->user();
        if ($user->role !== 'owner' && $user->branch_id !== $branchId) {
            abort(403, 'غير مصرح');
        }
    }
}