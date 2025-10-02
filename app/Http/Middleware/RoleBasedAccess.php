<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user has the required role
        if ($user->role !== $role) {
            // Redirect to appropriate dashboard based on user's actual role
            return $this->redirectToAppropriateDashboard($user->role);
        }

        return $next($request);
    }

    /**
     * Redirect user to their appropriate dashboard based on their role
     */
    private function redirectToAppropriateDashboard(string $role): Response
    {
        switch ($role) {
            case 'clmd_coordinator':
                return redirect()->route('dashboard');
            case 'teacher':
                return redirect()->route('dashboard');
            case 'school_coordinator':
            case 'district_coordinator':
            case 'division_coordinator':
                return redirect()->route('dashboard');
            default:
                return redirect()->route('dashboard');
        }
    }
}