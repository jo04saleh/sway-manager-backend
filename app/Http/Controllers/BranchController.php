<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'owner') {
            $branches = Branch::with('manager')->get();
        } else {
            $branches = Branch::where('id', $user->branch_id)->with('manager')->get();
        }

        return response()->json($branches);
    }

    public function store(Request $request)
    {
        $this->authorizeOwner($request);

        $request->validate([
            'name'       => 'required|string|max:255',
            'country'    => 'required|string|max:100',
            'flag'       => 'required|string|max:10',
            'currency'   => 'required|string|max:10',
            'symbol'     => 'required|string|max:10',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        $branch = Branch::create($request->all());
        return response()->json($branch, 201);
    }

    public function update(Request $request, Branch $branch)
    {
        $this->authorizeOwner($request);

        $request->validate([
            'name'       => 'sometimes|string|max:255',
            'country'    => 'sometimes|string|max:100',
            'flag'       => 'sometimes|string|max:10',
            'currency'   => 'sometimes|string|max:10',
            'symbol'     => 'sometimes|string|max:10',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        $branch->update($request->all());
        return response()->json($branch);
    }

    public function destroy(Request $request, Branch $branch)
    {
        $this->authorizeOwner($request);
        $branch->delete();
        return response()->json(['message' => 'تم حذف الفرع']);
    }

    private function authorizeOwner(Request $request)
    {
        if ($request->user()->role !== 'owner') {
            abort(403, 'غير مصرح');
        }
    }
}