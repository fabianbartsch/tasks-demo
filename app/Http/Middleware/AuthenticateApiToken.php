<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow OPTIONS requests for CORS/preflight
        if ($request->isMethod('OPTIONS')) {
            return $next($request);
        }

        // For proxy connections, allow initial handshake (initialize method) without auth
        $body = $request->getContent();
        $data = json_decode($body, true);
        
        // Allow initialize method through for proxy connections
        if (isset($data['method']) && $data['method'] === 'initialize') {
            return $next($request);
        }

        $token = $this->extractToken($request);

        if (!$token) {
            return response()->json(['error' => 'Unauthorized. Bearer token required.'], 401);
        }

        $user = User::where('api_token', hash('sha256', $token))->first();

        if (!$user) {
            return response()->json(['error' => 'Invalid token.'], 401);
        }

        // Set the authenticated user
        auth()->setUser($user);

        return $next($request);
    }

    /**
     * Extract Bearer token from Authorization header.
     */
    protected function extractToken(Request $request): ?string
    {
        $header = $request->header('Authorization');

        if (!$header) {
            return null;
        }

        if (str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }

        return null;
    }
}
