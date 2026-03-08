<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Contract;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['client', 'contract']);

        if ($request->user()->role !== 'owner') {
            $query->where('branch_id', $request->user()->branch_id);
        } elseif ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id'  => 'required|exists:branches,id',
            'client_id'  => 'required|exists:clients,id',
            'event_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'location'   => 'nullable|string|max:255',
            'zone'       => 'nullable|string|max:100',
            'guests'     => 'nullable|integer',
            'extras'     => 'nullable|string',
            'party_one'  => 'required|string|max:255',
            'total_price'=> 'required|numeric|min:0',
            'deposit'    => 'nullable|numeric|min:0',
        ]);

        // كشف تعارض الأوقات على مستوى الفرع
        $conflict = Event::where('branch_id', $request->branch_id)
            ->where('event_date', $request->event_date)
            ->where('location', $request->location)
            ->exists();

        if ($conflict) {
            return response()->json(['message' => 'تعارض في المواعيد: هناك فعالية في نفس القاعة والتاريخ'], 409);
        }

        $event = Event::create([
            'branch_id'  => $request->branch_id,
            'client_id'  => $request->client_id,
            'event_date' => $request->event_date,
            'start_time' => $request->start_time,
            'location'   => $request->location,
            'zone'       => $request->zone,
            'guests'     => $request->guests,
            'extras'     => $request->extras,
            'status'     => 'قادم',
        ]);

        $deposit   = $request->deposit ?? 0;
        $total     = $request->total_price;
        $remaining = $total - $deposit;

        // توليد العقد تلقائياً
        $contract = Contract::create([
            'event_id'    => $event->id,
            'party_one'   => $request->party_one,
            'total_price' => $total,
            'deposit'     => $deposit,
            'remaining'   => $remaining,
            'issued_at'   => now()->toDateString(),
        ]);

        // تحديث حالة الفعالية
        if ($remaining <= 0) {
            $event->update(['status' => 'مدفوع']);
        }

        return response()->json([
            'event'    => $event->load(['client', 'contract']),
            'contract' => $contract,
        ], 201);
    }

    public function show(Request $request, Event $event)
    {
        $this->authorizeBranch($request, $event->branch_id);
        return response()->json($event->load(['client', 'contract', 'payments', 'expenses']));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeBranch($request, $event->branch_id);

        $request->validate([
            'status'    => 'sometimes|in:قادم,مدفوع,غير مدفوع',
            'location'  => 'sometimes|string|max:255',
            'event_date'=> 'sometimes|date',
            'start_time'=> 'nullable|date_format:H:i',
            'guests'    => 'nullable|integer',
            'extras'    => 'nullable|string',
        ]);

        $event->update($request->all());
        return response()->json($event);
    }

    public function destroy(Request $request, Event $event)
    {
        $this->authorizeBranch($request, $event->branch_id);
        $event->delete();
        return response()->json(['message' => 'تم حذف الفعالية']);
    }

    private function authorizeBranch(Request $request, $branchId)
    {
        $user = $request->user();
        if ($user->role !== 'owner' && $user->branch_id !== $branchId) {
            abort(403, 'غير مصرح');
        }
    }
}