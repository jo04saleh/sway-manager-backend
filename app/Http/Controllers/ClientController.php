<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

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
            'branch_id' => 'required|exists:branches,id',
            'name'      => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'city'      => 'nullable|string|max:100',
            'notes'     => 'nullable|string',
        ]);

        $this->authorizeBranch($request, $request->branch_id);

        $client = Client::create($request->all());
        return response()->json($client, 201);
    }

    public function show(Request $request, Client $client)
    {
        $this->authorizeBranch($request, $client->branch_id);
        return response()->json($client->load('events'));
    }

    public function update(Request $request, Client $client)
    {
        $this->authorizeBranch($request, $client->branch_id);

        $request->validate([
            'name'  => 'sometimes|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city'  => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $client->update($request->all());
        return response()->json($client);
    }

    public function destroy(Request $request, Client $client)
    {
        $this->authorizeBranch($request, $client->branch_id);
        $client->delete();
        return response()->json(['message' => 'تم حذف العميل']);
    }

    private function authorizeBranch(Request $request, $branchId)
    {
        $user = $request->user();
        if ($user->role !== 'owner' && $user->branch_id !== $branchId) {
            abort(403, 'غير مصرح');
        }
    }
}