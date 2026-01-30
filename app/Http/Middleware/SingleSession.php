<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class SingleSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();
        $currentSessionId = Session::getId();
        $cacheKey = "user_session_{$user->id}";
        $storedSessionId = Cache::get($cacheKey);

        // If there's a stored session and it's different from current
        if ($storedSessionId && $storedSessionId !== $currentSessionId) {
            // Check if the stored session is still valid
            $sessionPath = config('session.files') . '/' . $storedSessionId;
            
            if (file_exists($sessionPath)) {
                // Invalidate the old session
                unlink($sessionPath);
            }
            
            // Clear any other session data
            Cache::forget($cacheKey);
        }

        // Store current session
        Cache::put($cacheKey, $currentSessionId, now()->addHours(24));

        // Update user's last activity and session info
        $user->update([
            'last_activity' => now(),
            'current_session_id' => $currentSessionId,
            'last_ip' => $request->ip(),
            'last_user_agent' => $request->userAgent()
        ]);

        return $next($request);
    }
}
