<?php
// ✅ LOCALIZAÇÃO: app/Http/Middleware/CheckRole.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Uso nas rotas:
     *   middleware('role:superadmin')
     *   middleware('role:admin')
     *   middleware('role:estafeta')
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) return redirect()->route('login');

        $user    = Auth::user();
        $allowed = match ($role) {
            'superadmin' => $user->isSuperAdmin(),
            'admin'      => $user->isAdmin(),
            'estafeta'   => $user->isEstafeta(),
            default      => false,
        };

        if (!$allowed) abort(403, 'Acesso não autorizado.');

        return $next($request);
    }
}
