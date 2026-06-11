<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductServiceClient
{
    protected string $productServiceUrl;

    public function __construct()
    {
        $this->productServiceUrl = env('PRODUCT_SERVICE_URL', 'http://127.0.0.1:8004');
    }

    /**
     * Get single product details.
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
            Log::error("Gagal mendapatkan produk ID {$productId} dari Product Service: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Bulk validate and reduce stock via Product Service.
     */
    public function reduceStockBulk(array $items): bool
    {
        try {
            $response = Http::acceptJson()
                ->post($this->productServiceUrl . '/api/products/validate-stock', [
                    'items' => $items
                ]);

            return $response->successful() && $response->json('success');
        } catch (\Exception $e) {
            Log::error('Gagal memproses pengurangan stok di Product Service: ' . $e->getMessage());
            return false;
        }
    }
}
