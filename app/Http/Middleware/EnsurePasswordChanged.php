<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->must_change_password) {
            if (!$request->routeIs('profile.*', 'logout')) {
                return redirect()->route('profile.edit')->with('warning', 'You must change your password before continuing.');
            }
        }
        return $next($request);
    }
}