<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DestinationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['domestic', 'international'])],
        ]);

        $destinations = Destination::query()
            ->where('status', 1)
            ->where('type', $validated['type'])
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'status' => true,
            'type' => $validated['type'],
            'data' => $destinations,
        ]);
    }
}
