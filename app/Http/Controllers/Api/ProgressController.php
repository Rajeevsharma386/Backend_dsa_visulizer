<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProgressController extends Controller
{
    // Demo endpoint. Add authentication and authorize ownership before production use.
    public function index(Request $request)
    {
        $validated = $request->validate(['user_id' => ['required', 'integer', 'min:1']]);
        $rows = DB::table('user_progress')
            ->where('user_id', $validated['user_id'])
            ->orderByDesc('updated_at')
            ->get();

        return response()->json(['data' => $rows]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'min:1'],
            'algorithm_slug' => ['required', 'string', 'exists:algorithms,slug'],
            'completed' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $now = now();
        DB::table('user_progress')->updateOrInsert(
            ['user_id' => $validated['user_id'], 'algorithm_slug' => $validated['algorithm_slug']],
            [
                'completed' => $validated['completed'],
                'notes' => $validated['notes'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        return response()->json(['message' => 'Progress saved successfully'], 201);
    }
}
