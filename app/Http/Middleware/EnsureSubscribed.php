<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Billing gate: no WhatsApp feature opens before an active subscription.
 */
class EnsureSubscribed
{
    public function handle(Request $request, Closure $next): Response
    {
        $workspace = $request->user()?->currentWorkspace();

        if (! $workspace || ! $workspace->hasActiveSubscription()) {
            return redirect()->route('billing')
                ->with('status', 'Subscribe to unlock WhatsApp features.');
        }

        return $next($request);
    }
}
