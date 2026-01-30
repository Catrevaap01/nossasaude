<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Shift;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            
            // Handle single session enforcement
            $this->handleSingleSession($user, $request);
            
            $request->session()->regenerate();
            
            // Check if user needs to start a shift
            if (($user->isDoctor() || $user->isNurse()) && !$this->hasActiveShift($user)) {
                return redirect()->route('shifts.force-start')
                    ->with('info', 'Bem-vindo! Deve iniciar um turno para aceder ao sistema.');
            }
            
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'As credenciais fornecidas não correspondem aos nossos registos.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        if ($user) {
            // End active shift if exists
            $activeShift = Shift::where('user_id', $user->id)
                ->where('status', 'active')
                ->first();
                
            if ($activeShift) {
                $activeShift->update([
                    'end_time' => now(),
                    'status' => 'completed',
                    'notes' => ($activeShift->notes ?? '') . ' [Turno finalizado no logout]'
                ]);
            }
            
            // Clear session cache
            Cache::forget("user_session_{$user->id}");
            
            // Clear user session info
            $user->update([
                'current_session_id' => null,
                'last_activity' => now()
            ]);
        }
        
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Sessão terminada com sucesso.');
    }

    private function handleSingleSession(User $user, Request $request)
    {
        $currentSessionId = Session::getId();
        $cacheKey = "user_session_{$user->id}";
        $storedSessionId = Cache::get($cacheKey);

        // If user has an existing session on another device
        if ($storedSessionId && $storedSessionId !== $currentSessionId) {
            // Invalidate the old session
            $sessionPath = config('session.files') . '/' . $storedSessionId;
            if (file_exists($sessionPath)) {
                unlink($sessionPath);
            }
            
            // Log the session takeover
            \Log::info("Session takeover for user {$user->id}", [
                'old_session' => $storedSessionId,
                'new_session' => $currentSessionId,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }

        // Store new session
        Cache::put($cacheKey, $currentSessionId, now()->addHours(24));
        
        // Update user info
        $user->update([
            'current_session_id' => $currentSessionId,
            'last_activity' => now(),
            'last_ip' => $request->ip(),
            'last_user_agent' => $request->userAgent()
        ]);
    }

    private function hasActiveShift(User $user): bool
    {
        return Shift::where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();
    }
}
