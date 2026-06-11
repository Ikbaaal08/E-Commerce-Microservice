<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Services\ProductClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    protected ProductClient $productClient;

    public function __construct(ProductClient $productClient)
    {
        $this->productClient = $productClient;
    }

    /**
     * Build the full cart response for a user.
     */
    private function buildCartResponse($userId)
    {
        $cartItems = CartItem::where('user_id', $userId)->get();
        $items = [];
        $grandTotal = 0;

        foreach ($cartItems as $item) {
            $product = $this->productClient->getProduct((int) $item->product_id);
            
            if ($product) {
                $subtotal = $product['price'] * $item->quantity;
                $grandTotal += $subtotal;
                
                $items[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $product['name'],
                    'product_slug' => $product['slug'],
                    'price' => (float) $product['price'],
                    'stock' => $product['stock'],
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal
                ];
            } else {
                $items[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => 'Produk tidak tersedia',
                    'product_slug' => '',
                    'price' => 0.0,
                    'stock' => 0,
                    'quantity' => $item->quantity,
                    'subtotal' => 0.0,
                    'unavailable' => true
                ];
            }
        }

        return [
            'items' => $items,
            'grand_total' => $grandTotal
        ];
    }

    /**
     * Get all cart items for the authenticated user, fetching product details.
     */
    public function index(Request $request)
    {
        $user = $request->get('user');
        $userId = $user['id'];
        $cartData = $this->buildCartResponse($userId);
        return response()->json([
            'success' => true,
            'data' => $cartData
        ]);
    }

    /**
     * Add a product to the cart (or increment quantity if already exists).
     */
    public function store(Request $request)
    {
        $user = $request->get('user');
        $userId = $user['id'];

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $productId = (int) $request->product_id;
        $quantity = (int) $request->quantity;

        // Verify product existence and stock via Product Service
        $product = $this->productClient->getProduct($productId);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan di katalog'
            ], 404);
        }

        if ($product['stock'] < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi. Tersedia: ' . $product['stock']
            ], 400);
        }

        // Add or update cart item
        $cartItem = CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            if ($product['stock'] < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Total kuantitas melebihi stok yang tersedia. Tersedia: ' . $product['stock']
                ], 400);
            }
            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }

        // Return the complete updated cart (no need for follow-up GET)
        $cartData = $this->buildCartResponse($userId);
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang belanja',
            'data' => $cartData
        ], 201);
    }

    /**
     * Update quantity of a product in the cart.
     */
    public function update(Request $request, $productId)
    {
        $user = $request->get('user');
        $userId = $user['id'];

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $productId = (int) $productId;
        $quantity = (int) $request->quantity;

        $cartItem = CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Item keranjang belanja tidak ditemukan'
            ], 404);
        }

        // Verify product stock via Product Service
        $product = $this->productClient->getProduct($productId);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan di katalog'
            ], 404);
        }

        if ($product['stock'] < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi. Tersedia: ' . $product['stock']
            ], 400);
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        // Return the complete updated cart (no need for follow-up GET)
        $cartData = $this->buildCartResponse($userId);
        return response()->json([
            'success' => true,
            'message' => 'Kuantitas produk berhasil diperbarui',
            'data' => $cartData
        ]);
    }

    /**
     * Remove a product from the cart.
     */
    public function destroy(Request $request, $productId)
    {
        $user = $request->get('user');
        $userId = $user['id'];
        $productId = (int) $productId;

        $cartItem = CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Item keranjang belanja tidak ditemukan'
            ], 404);
        }

        $cartItem->delete();

        // Return the complete updated cart (no need for follow-up GET)
        $cartData = $this->buildCartResponse($userId);
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari keranjang belanja',
            'data' => $cartData
        ]);
    }

    /**
     * Clear all cart items (useful for internal checkout).
     */
    public function clear(Request $request)
    {
        $user = $request->get('user');
        $userId = $user['id'];

        CartItem::where('user_id', $userId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Keranjang belanja berhasil dikosongkan'
        ]);
    }
}
