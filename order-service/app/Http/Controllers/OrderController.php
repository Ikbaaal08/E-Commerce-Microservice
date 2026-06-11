<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartServiceClient;
use App\Services\ProductServiceClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    protected CartServiceClient $cartServiceClient;
    protected ProductServiceClient $productServiceClient;

    public function __construct(
        CartServiceClient $cartServiceClient,
        ProductServiceClient $productServiceClient
    ) {
        $this->cartServiceClient = $cartServiceClient;
        $this->productServiceClient = $productServiceClient;
    }

    /**
     * Get order history of the authenticated user.
     */
    public function index(Request $request)
    {
        $user = $request->get('user');
        $userId = $user['id'];

        $orders = Order::with('items')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    /**
     * Show detailed invoice of a specific order.
     */
    public function show(Request $request, $id)
    {
        $user = $request->get('user');
        $userId = $user['id'];

        $order = Order::with('items')
            ->where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'invoice' => $order
        ]);
    }

    /**
     * Checkout process.
     */
    public function checkout(Request $request)
    {
        $user = $request->get('user');
        $userId = $user['id'];
        $authHeader = $request->header('Authorization');

        $validator = Validator::make($request->all(), [
            'shipping_address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // 1. Fetch cart data from Cart Service
        $cart = $this->cartServiceClient->getCart($authHeader);

        if (!$cart || empty($cart['items'])) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja Anda kosong, tidak dapat melakukan checkout'
            ], 400);
        }

        $itemsToReduce = [];
        $validatedItems = [];

        // 2 & 3. Fetch stock from Product Service & Validate stock
        foreach ($cart['items'] as $item) {
            // Check if item was marked unavailable in Cart Service
            if (!empty($item['unavailable'])) {
                return response()->json([
                    'success' => false,
                    'message' => "Produk ID {$item['product_id']} sudah tidak tersedia"
                ], 400);
            }

            $product = $this->productServiceClient->getProduct((int) $item['product_id']);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => "Produk ID {$item['product_id']} tidak ditemukan di katalog"
                ], 404);
            }

            if ($product['stock'] < $item['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok produk '{$product['name']}' tidak mencukupi. Tersedia: {$product['stock']}, Diminta: {$item['quantity']}"
                ], 400);
            }

            $itemsToReduce[] = [
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity']
            ];

            $validatedItems[] = [
                'product_id' => $item['product_id'],
                'product_name' => $product['name'],
                'price' => (float) $product['price'],
                'quantity' => $item['quantity']
            ];
        }

        // 4. Save order within local DB transaction
        DB::beginTransaction();
        try {
            $orderNumber = 'ORD-' . strtoupper(uniqid());

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'total_price' => $cart['grand_total'],
                'status' => 'pending',
                'shipping_address' => $request->shipping_address
            ]);

            foreach ($validatedItems as $vItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $vItem['product_id'],
                    'product_name' => $vItem['product_name'],
                    'price' => $vItem['price'],
                    'quantity' => $vItem['quantity']
                ]);
            }

            // 5. Reduce product stock in Product Service
            $stockReduced = $this->productServiceClient->reduceStockBulk($itemsToReduce);
            if (!$stockReduced) {
                throw new \Exception("Stok di katalog berubah atau tidak mencukupi saat checkout diproses");
            }

            // 6. Clear user's cart in Cart Service
            $cartCleared = $this->cartServiceClient->clearCart($authHeader);
            if (!$cartCleared) {
                throw new \Exception("Gagal mengosongkan keranjang belanja");
            }

            DB::commit();

            // Load fresh relations for response
            $order->load('items');

            // Return invoice with cleared cart state
            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat (Checkout Sukses)',
                'invoice' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'user_id' => $order->user_id,
                    'shipping_address' => $order->shipping_address,
                    'items' => $order->items,
                    'total_price' => (float) $order->total_price,
                    'status' => $order->status,
                    'created_at' => $order->created_at
                ],
                'data' => [
                    'items' => [],
                    'grand_total' => 0
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Proses checkout gagal: ' . $e->getMessage()
            ], 500);
        }
    }
}
