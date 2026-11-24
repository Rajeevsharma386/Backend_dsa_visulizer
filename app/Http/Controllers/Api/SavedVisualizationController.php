<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SavedVisualizationController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['sometimes', 'integer', 'min:1'],
            'type' => ['sometimes', 'in:tree,graph'],
        ]);
        $query = DB::table('saved_visualizations')
            ->where('user_id', $validated['user_id'] ?? 1)
            ->orderByDesc('updated_at');
        if (!empty($validated['type'])) $query->where('type', $validated['type']);
        return response()->json(['data' => $query->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['sometimes', 'integer', 'min:1'],
            'type' => ['required', 'in:tree,graph'],
            'name' => ['required', 'string', 'max:120'],
            'data' => ['required', 'array'],
        ]);
        $id = DB::table('saved_visualizations')->insertGetId([
            'user_id' => $validated['user_id'] ?? 1,
            'type' => $validated['type'],
            'name' => $validated['name'],
            'data' => json_encode($validated['data']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json(['message' => 'Visualization saved', 'id' => $id], 201);
    }

    public function show(Request $request, int $id)
    {
        $userId = (int) $request->query('user_id', 1);
        $row = DB::table('saved_visualizations')->where('id', $id)->where('user_id', $userId)->first();
        if (!$row) return response()->json(['message' => 'Saved visualization not found'], 404);
        $row->data = json_decode($row->data, true);
        return response()->json(['data' => $row]);
    }

    public function destroy(Request $request, int $id)
    {
        $userId = (int) $request->query('user_id', 1);
        $deleted = DB::table('saved_visualizations')->where('id', $id)->where('user_id', $userId)->delete();
        if (!$deleted) return response()->json(['message' => 'Saved visualization not found'], 404);
        return response()->json(['message' => 'Visualization deleted']);
    }
}
