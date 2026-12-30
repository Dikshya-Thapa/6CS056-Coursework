<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CollectorApprovalMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (!$user || $user->role !== 'collector') {
            abort(403, 'Unauthorized access.');
        }

        if ($user->collector_status !== 'approved') {
            return redirect()->route('collector.approval');
        }

        return $next($request);
    }
}