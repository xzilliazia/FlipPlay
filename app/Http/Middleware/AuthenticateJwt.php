<?php

namespace App\Http\Middleware;

use App\Services\JwtTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateJwt
{
    public function handle(Request $request, Closure $next): Response
    {
        $identity = app(JwtTokenService::class)->authenticate($request->bearerToken());

        if ($identity === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->attributes->set('jwt_token_id', $identity['token_id']);
        $request->setUserResolver(fn () => $identity['user']);

        return $next($request);
    }
}
