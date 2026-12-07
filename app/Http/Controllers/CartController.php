<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    protected function getCart(): array
    {
        return Session::get('cart', []);
    }

    protected function saveCart(array $cart): void
    {
        Session::put('cart', $cart);
    }

    public function index()
    {
        $cart = $this->getCart();
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if (!$product || !$product->is_active || $product->type !== 'physical') {
                continue;
            }

            $quantity = min($item['quantity'], $product->isInStock() ? $product->stock_quantity : 0);
            if ($quantity <= 0) {
                continue;
            }

            $price = $product->current_price;
            $total = $price * $quantity;
            $subtotal += $total;

            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'price' => $price,
                'total' => $total,
            ];
        }

        $shipping = $subtotal > 500 ? 0 : 30;
        $tax = $subtotal * 0.05;
        $total = $subtotal + $shipping + $tax;

        return view('pages.cart', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active || $product->type !== 'physical') {
            return back()->with('error', 'Product is not available.');
        }

        if (!$product->isInStock()) {
            return back()->with('error', 'Product is out of stock.');
        }

        $maxQuantity = $product->track_inventory ? $product->stock_quantity : 99;
        $quantity = min($request->integer('quantity', 1), $maxQuantity);

        $cart = $this->getCart();
        $key = $product->id;

        if (isset($cart[$key])) {
            $newQuantity = min($cart[$key]['quantity'] + $quantity, $maxQuantity);
            $cart[$key]['quantity'] = $newQuantity;
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
            ];
        }

        $this->saveCart($cart);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Added to cart',
                'cart_count' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        $product = Product::findOrFail($productId);
        $cart = $this->getCart();
        $key = $productId;

        if (!isset($cart[$key])) {
            return back()->with('error', 'Product not in cart.');
        }

        $maxQuantity = $product->track_inventory ? $product->stock_quantity : 99;
        $quantity = min($request->quantity, $maxQuantity);

        if ($quantity > 0) {
            $cart[$key]['quantity'] = $quantity;
        } else {
            unset($cart[$key]);
        }

        $this->saveCart($cart);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'cart_count' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove($productId)
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        $this->saveCart($cart);

        return back()->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        Session::forget('cart');
        return back()->with('success', 'Cart cleared.');
    }

    public function count()
    {
        $cart = $this->getCart();
        return response()->json(['count' => array_sum(array_column($cart, 'quantity'))]);
    }
}