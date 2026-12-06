<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DinasAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('dinas')->check()) {
            return redirect()->route('dinas.login')->with('error', 'Silakan pilih dinas dan masukkan PIN terlebih dahulu.');
        }

        return $next($request);
    }
}

