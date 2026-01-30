<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermissions
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        switch ($role) {
            case 'admin':
                if (!$user->isAdmin()) {
                    abort(403, 'Acesso negado. Apenas administradores.');
                }
                break;
            case 'doctor':
                if (!$user->isDoctor() && !$user->isAdmin()) {
                    abort(403, 'Acesso negado. Apenas médicos.');
                }
                break;
            case 'nurse':
                if (!$user->isNurse() && !$user->isDoctor() && !$user->isAdmin()) {
                    abort(403, 'Acesso negado. Apenas enfermeiros.');
                }
                break;
            case 'medical':
                if (!$user->isDoctor() && !$user->isNurse() && !$user->isAdmin()) {
                    abort(403, 'Acesso negado. Apenas profissionais de saúde.');
                }
                break;
        }

        return $next($request);
    }
}
