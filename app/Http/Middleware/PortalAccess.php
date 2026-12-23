<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PortalAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user?->is_admin || (int)$user->auth_version !== $request->session()->get('version')) {
            return redirect('/admin/login');
        }
        if ($user->must_change && !$request->is('admin/password','admin/logout')) {
            return redirect('/admin/password');
        }
        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Robots-Tag', 'noindex');
        return $response;
    }
}
