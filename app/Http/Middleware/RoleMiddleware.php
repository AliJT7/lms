<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Usage: middleware('role:admin') or middleware(['role:teacher','role:...'])
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        $roles = array_map('strval', $roles);
        $userRoleName = $user->role?->name;

        if (in_array((string) $userRoleName, $roles, true)) {
            return $next($request);
        }

        // Redirect to appropriate dashboard with an error message
        $redirectRoute = match($userRoleName) {
            'admin'   => 'admin.dashboard',
            'teacher' => 'teacher.dashboard',
            default   => 'student.dashboard',
        };

        return redirect()->route($redirectRoute)->with('error', 'Unauthorized access. You do not have permission to view that page.');
    }
}

