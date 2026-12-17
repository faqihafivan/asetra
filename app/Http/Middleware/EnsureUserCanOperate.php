<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanOperate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->canOperate()) {
            abort(403, 'Akses ditolak. Akun Anda berstatus Pemantau (Read-Only) dan tidak dapat mengubah data inventaris.');
        }

        return $next($request);
    }
}
