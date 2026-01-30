<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Shift;

class RequireActiveShift
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        
        // Only apply to doctors and nurses
        if (!$user || (!$user->isDoctor() && !$user->isNurse())) {
            return $next($request);
        }

        // Check if user has an active shift
        $activeShift = Shift::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        // Allow access to shift management routes
        $allowedRoutes = [
            'shifts.store',
            'shifts.index', 
            'logout',
            'shifts.force-start'
        ];

        if (in_array($request->route()->getName(), $allowedRoutes)) {
            return $next($request);
        }

        // If no active shift, redirect to shift start page
        if (!$activeShift) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Turno não iniciado',
                    'redirect' => route('shifts.force-start')
                ], 403);
            }
            
            return redirect()->route('shifts.force-start')
                ->with('warning', 'Deve iniciar um turno para aceder ao sistema.');
        }

        // Check if shift has exceeded maximum duration (12 hours)
        if ($activeShift->start_time->diffInHours(now()) > 12) {
            // Auto-end the shift
            $activeShift->update([
                'end_time' => now(),
                'status' => 'completed',
                'notes' => ($activeShift->notes ?? '') . ' [Turno finalizado automaticamente após 12 horas]'
            ]);

            // Force logout
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('warning', 'Turno finalizado automaticamente. Faça login novamente.');
        }

        return $next($request);
    }
}
