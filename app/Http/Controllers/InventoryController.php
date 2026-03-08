<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryOperation;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::with('operations');

        if ($request->user()->role !== 'owner') {
            $query->where('branch_id', $request->user()->branch_id);
        } elseif ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        $items = $query->get()->map(function ($item) {
            $item->current_qty = $item->operations->reduce(function ($carry, $op) {
                return $op->type === 'add' ? $carry + $op->qty : $carry - $op->qty;
            }, 0);
            $item->is_low = $item->current_qty <= $item->min_qty;
            return $item;
        });

        return response()->json($items);
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name'      => 'required|string|max:255',
            'unit'      => 'nullable|string|max:50',
            'min_qty'   => 'nullable|integer|min:0',
            'initial_qty'=> 'nullable|integer|min:0',
        ]);

        $this->authorizeBranch($request, $request->branch_id);

        $item = InventoryItem::create([
            'branch_id' => $request->branch_id,
            'name'      => $request->name,
            'unit'      => $request->unit ?? 'قطعة',
            'min_qty'   => $request->min_qty ?? 0,
        ]);

        if ($request->initial_qty > 0) {
            InventoryOperation::create([
                'inventory_item_id' => $item->id,
                'type'              => 'add',
                'qty'               => $request->initial_qty,
                'operation_date'    => now()->toDateString(),
            ]);
        }

        return response()->json($item, 201);
    }

    public function addOperation(Request $request, InventoryItem $inventoryItem)
    {
        $this->authorizeBranch($request, $inventoryItem->branch_id);

        $request->validate([
            'type'           => 'required|in:add,out',
            'qty'            => 'required|integer|min:1',
            'event_id'       => 'nullable|exists:events,id',
            'note'           => 'nullable|string',
            'operation_date' => 'nullable|date',
        ]);

        $op = InventoryOperation::create([
            'inventory_item_id' => $inventoryItem->id,
            'event_id'          => $request->event_id,
            'type'              => $request->type,
            'qty'               => $request->qty,
            'note'              => $request->note,
            'operation_date'    => $request->operation_date ?? now()->toDateString(),
        ]);

        return response()->json($op, 201);
    }

    public function destroy(Request $request, InventoryItem $inventoryItem)
    {
        $this->authorizeBranch($request, $inventoryItem->branch_id);
        $inventoryItem->delete();
        return response()->json(['message' => 'تم حذف العنصر']);
    }

    private function authorizeBranch(Request $request, $branchId)
    {
        $user = $request->user();
        if ($user->role !== 'owner' && $user->branch_id !== $branchId) {
            abort(403, 'غير مصرح');
        }
    }
}