<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        $query = Contract::with(['event.client', 'event.branch', 'payments']);

        if ($request->user()->role !== 'owner') {
            $query->whereHas('event', function ($q) use ($request) {
                $q->where('branch_id', $request->user()->branch_id);
            });
        } elseif ($request->branch_id) {
            $query->whereHas('event', function ($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        return response()->json($query->latest()->get());
    }

    public function show(Request $request, Contract $contract)
    {
        $contract->load(['event.client', 'event.branch', 'payments']);

        $user = $request->user();
        if ($user->role !== 'owner' && $contract->event->branch_id !== $user->branch_id) {
            abort(403, 'غير مصرح');
        }

        return response()->json($contract);
    }
}