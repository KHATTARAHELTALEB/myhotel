<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $staff = Auth::guard('staff')->user();

        if (!$staff) {
            return redirect()->route('staff.login');
        }

        if (!$staff->role) {
            abort(403, 'No role assigned.');
        }

        $permissions = json_decode($staff->role->permissions, true);

        if (!is_array($permissions)) {
            abort(403, 'Invalid permissions configuration.');
        }

        if (in_array('all', $permissions) || in_array($permission, $permissions)) {
            return $next($request);
        }

        abort(403, 'Unauthorized action.');
    }
}
