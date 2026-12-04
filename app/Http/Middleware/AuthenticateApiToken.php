<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authenticates MCP requests with a personal API token sent as "Authorization: Bearer flk_...".
 * The request then runs as the token's owner, so every tool only sees that farmer's own data.
 */
class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $plain = $request->bearerToken();
        $token = $plain ? ApiToken::findByPlain($plain) : null;

        if (! $token) {
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => null,
                'error' => ['code' => -32001, 'message' => 'Unauthenticated: send a valid FarmLedger API token as a Bearer token.'],
            ], 401, ['WWW-Authenticate' => 'Bearer realm="FarmLedger MCP"']);
        }

        // update at most once a minute to avoid a write on every MCP message
        if (! $token->last_used_at || $token->last_used_at->lt(now()->subMinute())) {
            $token->forceFill(['last_used_at' => now()])->saveQuietly();
        }

        Auth::setUser($token->user);
        $request->setUserResolver(fn () => $token->user);

        return $next($request);
    }
}
