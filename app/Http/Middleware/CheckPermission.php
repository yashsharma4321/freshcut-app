<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Rider\RiderApiController;

use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  public function handle(Request $request, Closure $next, $permission): Response
{
    $user = Auth::user();

    // Super admin bypass
    if ($user && $user->role === 'super admin') {
        return $next($request);
    }

    // Get permissions from session
    $permissions = session('user_permissions', []);

    // Check if the permission is granted
    if (in_array($permission, $permissions)) {
        return $next($request);
    }

    abort(403, 'Unauthorized');
}



     
}
