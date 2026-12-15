<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Guru
{
    public function handle(Request $request, Closure $next)
    {
        return $request->session()->get('guru') ? $next($request) : redirect('/guru/login');
    }
}
