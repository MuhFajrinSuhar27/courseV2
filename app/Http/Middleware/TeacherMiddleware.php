<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TeacherMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Match exactly how Doctor middleware works
        if(Auth::user()->role === 'teacher'){ // Use == instead of ===
            return $next($request);
        }
        abort(403);
    }
}

