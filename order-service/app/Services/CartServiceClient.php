<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CartServiceClient
{
    protected string $cartServiceUrl;

    public function __construct()
    {
        $this->cartServiceUrl = env('CART_SERVICE_URL', 'http://127.0.0.1:8002');
    }

    /**
     * Fetch user's cart from Cart Service.
     */
    public function getCart(string $authHeader): ?array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => $authHeader,
                'Accept' => 'application/json'
            ])->get($this->cartServiceUrl . '/api/cart');

            if ($response->successful() && $response->json('success')) {
                return $response->json('data');
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data dari Cart Service: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Clear user's cart after successful checkout.
     */
    public function clearCart(string $authHeader): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => $authHeader,
                'Accept' => 'application/json'
            ])->delete($this->cartServiceUrl . '/api/cart');

            return $response->successful() && $response->json('success');
        } catch (\Exception $e) {
            Log::error('Gagal mengosongkan Cart di Cart Service: ' . $e->getMessage());
            return false;
        }
    }
}
