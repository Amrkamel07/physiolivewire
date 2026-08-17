<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckDashboardAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && in_array($user->role, ['doctor', 'admin', 'receptionist'], true)) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Access denied: Staff only.');
    }
}
