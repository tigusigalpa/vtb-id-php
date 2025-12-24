<?php

namespace Tigusigalpa\VTBID\Middleware;

use Closure;
use Illuminate\Http\Request;

class VTBIDAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('vtbid_access_token')) {
            return redirect()->route('vtbid.redirect');
        }

        return $next($request);
    }
}
