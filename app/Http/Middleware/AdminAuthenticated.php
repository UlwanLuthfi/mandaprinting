<?php

namespace App\Http\Middleware;

use App\Support\UiPrototypeStore;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session()->has(UiPrototypeStore::ADMIN_SESSION_KEY)) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses panel admin.');
        }

        return $next($request);
    }
}
