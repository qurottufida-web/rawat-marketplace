<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

class ApiToken
{
    public function handle(Request $request, Closure $next)
    {
        // Sebagian shared hosting membuang header Authorization, jadi X-Api-Token juga diterima.
        $token = $request->bearerToken() ?: $request->header('X-Api-Token');
        $user = $token ? User::where('api_token', hash('sha256', $token))->first() : null;

        if (! $user || ! $user->is_active) {
            throw new AuthenticationException;
        }
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
