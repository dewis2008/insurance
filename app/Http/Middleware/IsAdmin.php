<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() === null) {
            return redirect('/login');
        }

        if ($request->user()->type !== 'admin') {
            abort(403, 'Prieiga uždrausta.');
        }

        return $next($request);
    }
}
