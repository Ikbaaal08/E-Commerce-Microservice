<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMicroservice
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');
        
        if (!$authHeader) {
            return response()->json([
                'success' => false,
                'message' => 'Token otentikasi tidak disediakan'
            ], 401);
        }

        try {
            // Call Auth Service to verify the token
            $authServiceUrl = env('AUTH_SERVICE_URL', 'http://127.0.0.1:8001');
            $response = Http::withHeaders([
                'Authorization' => $authHeader,
                'Accept' => 'application/json'
            ])->post($authServiceUrl . '/api/verify');

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token otentikasi tidak valid atau kedaluwarsa'
                ], 401);
            }

            $user = $response->json('user');
            
            // Inject user details into request attributes
            $request->attributes->set('user', $user);

            return $next($request);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghubungkan ke Auth Service'
            ], 500);
        }
    }
}
