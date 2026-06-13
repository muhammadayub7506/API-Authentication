<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $sessions = $request->user()
            ->tokens()
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($token) => [
                'token_id'       => $token->id,
                'token_name'     => $token->name,
                'session_start'  => $token->created_at,
                'last_used_at'   => $token->last_used_at,
                'is_current'     => $token->id === $request->user()->currentAccessToken()->id,
            ]);

        return response()->json(['sessions' => $sessions]);
    }
}
