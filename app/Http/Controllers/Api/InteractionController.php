<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Interaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InteractionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page_url'   => 'required|string|max:2048',
            'event_type' => 'required|string|max:100',
            'event_data' => 'nullable|array',
        ]);

        $interaction = Interaction::create([
            'user_id'    => $request->user()->id,
            'page_url'   => $validated['page_url'],
            'event_type' => $validated['event_type'],
            'event_data' => $validated['event_data'] ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Log::info('Interaction logged', [
            'user_id'    => $request->user()->id,
            'event_type' => $interaction->event_type,
            'page_url'   => $interaction->page_url,
        ]);

        return response()->json([
            'message'     => 'Interaction logged successfully.',
            'interaction' => $interaction,
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->interactions()->latest('created_at');

        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $interactions = $query->paginate($request->integer('per_page', 15));

        return response()->json($interactions);
    }

    public function stats(Request $request): JsonResponse
    {
        $query = $request->user()->interactions();

        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $stats = $query->selectRaw('event_type, COUNT(*) as count')
            ->groupBy('event_type')
            ->orderByDesc('count')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->event_type => $row->count]);

        return response()->json([
            'stats' => $stats,
            'total' => $stats->sum(),
        ]);
    }
}
