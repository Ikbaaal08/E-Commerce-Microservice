<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductClient
{
    protected string $productServiceUrl;

    public function __construct()
    {
        $this->productServiceUrl = env('PRODUCT_SERVICE_URL', 'http://127.0.0.1:8004');
    }

    /**
     * Get product details by ID.
     */
    public function getProduct(int $productId): ?array
    {
        try {
            $response = Http::acceptJson()
                ->get($this->productServiceUrl . '/api/products/' . $productId);

            if ($response->successful() && $response->json('success')) {
                return $response->json('data');
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data produk dari Product Service: ' . $e->getMessage());
            return null;
        }
    }
}
