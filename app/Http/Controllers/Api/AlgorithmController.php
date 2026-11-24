<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlgorithmController extends Controller
{
    public function index()
    {
        $algorithms = DB::table('algorithms')->orderBy('category')->orderBy('name')->get();
        return response()->json(['data' => $algorithms]);
    }

    public function show(string $slug)
    {
        $algorithm = DB::table('algorithms')->where('slug', $slug)->first();
        if (!$algorithm) {
            return response()->json(['message' => 'Algorithm not found'], 404);
        }
        return response()->json(['data' => $algorithm]);
    }
}
