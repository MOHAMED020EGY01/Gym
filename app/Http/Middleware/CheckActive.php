<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $employee = Auth::user();
        if ($employee->status == 'active') {
            return $next($request);
        }
        return redirect()->route('unauthorized');
    }
}
