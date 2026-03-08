<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Contract;
use App\Models\Event;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['contract.event.client']);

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
            'contract_id' => 'required|exists:contracts,id',
            'branch_id'   => 'required|exists:branches,id',
            'amount'      => 'required|numeric|min:0.01',
            'method'      => 'required|in:نقد,تحويل,بطاقة',
            'note'        => 'nullable|string',
            'paid_at'     => 'nullable|date',
        ]);

        $this->authorizeBranch($request, $request->branch_id);

        $payment = Payment::create([
            'contract_id' => $request->contract_id,
            'branch_id'   => $request->branch_id,
            'amount'      => $request->amount,
            'method'      => $request->method,
            'note'        => $request->note,
            'paid_at'     => $request->paid_at ?? now()->toDateString(),
        ]);

        // تحديث المتبقي في العقد
        $contract = Contract::find($request->contract_id);
        $totalPaid = Payment::where('contract_id', $contract->id)->sum('amount');
        $remaining = $contract->total_price - $totalPaid;
        $contract->update(['remaining' => max(0, $remaining)]);

        // تحديث حالة الفعالية تلقائياً
        if ($remaining <= 0) {
            Event::where('id', $contract->event_id)->update(['status' => 'مدفوع']);
        } else {
            Event::where('id', $contract->event_id)->update(['status' => 'غير مدفوع']);
        }

        return response()->json($payment->load('contract'), 201);
    }

    public function show(Request $request, Payment $payment)
    {
        $this->authorizeBranch($request, $payment->branch_id);
        return response()->json($payment->load('contract.event.client'));
    }

    private function authorizeBranch(Request $request, $branchId)
    {
        $user = $request->user();
        if ($user->role !== 'owner' && $user->branch_id !== $branchId) {
            abort(403, 'غير مصرح');
        }
    }
}