<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authenticates developer API calls with a workspace key sent as a Bearer token.
 * Keys are stored hashed; the raw key is only shown once at creation.
 */
class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $raw = $request->bearerToken();

        if (! $raw) {
            return response()->json(['error' => 'Missing API key.'], 401);
        }

        $key = ApiKey::findByRawKey($raw);

        if (! $key || $key->revoked_at !== null) {
            return response()->json(['error' => 'Invalid API key.'], 401);
        }

        $key->forceFill(['last_used_at' => now()])->saveQuietly();
        $request->attributes->set('workspace', $key->workspace);

        return $next($request);
    }
}
