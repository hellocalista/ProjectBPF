<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPelanggan
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(auth()->check() && auth()->user()->role === 'pelanggan', 403);

        return $next($request);
    }
}