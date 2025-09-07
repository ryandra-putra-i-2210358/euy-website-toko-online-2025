<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CustomerAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('customer_id')) {
            return redirect()->route('sign')->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
