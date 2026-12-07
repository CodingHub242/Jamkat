<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    protected function getCart(): array
    {
        return Session::get('cart', []);
    }

    protected function getCartItems(): array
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

        return $cartItems;
    }

    protected function calculateTotals(array $cartItems): array
    {
        $subtotal = array_sum(array_column($cartItems, 'total'));
        $shipping = $subtotal > 500 ? 0 : 30;
        $tax = $subtotal * 0.05;
        $total = $subtotal + $shipping + $tax;

        return compact('subtotal', 'shipping', 'tax', 'total');
    }

    public function index()
    {
        $cartItems = $this->getCartItems();

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totals = $this->calculateTotals($cartItems);
        $customer = Auth::guard('web')->user()?->customer;

        return view('pages.checkout', compact('cartItems', 'totals', 'customer'));
    }

    public function process(Request $request)
    {
        $cartItems = $this->getCartItems();

        if (empty($cartItems)) {
            return back()->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'region' => 'required|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:cod,mobile_money,bank_transfer',
        ]);

        $totals = $this->calculateTotals($cartItems);

        DB::beginTransaction();
        try {
            $user = Auth::guard('web')->user();
            $customer = null;

            if ($user && $user->customer) {
                $customer = $user->customer;
                $customer->update($request->only(['phone', 'address']));
            } else {
                $customer = Customer::create([
                    'user_id' => $user?->id,
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'status' => 'active',
                ]);
            }

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'status' => 'pending',
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'shipping' => $totals['shipping'],
                'discount' => 0,
                'total' => $totals['total'],
                'currency' => 'GHS',
                'billing_address' => [
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'region' => $request->region,
                ],
                'shipping_address' => [
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'region' => $request->region,
                ],
                'notes' => $request->notes,
            ]);

            foreach ($cartItems as $item) {
                $product = $item['product'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->short_description,
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['total'],
                ]);

                if ($product->track_inventory) {
                    $product->decrement('stock_quantity', $item['quantity']);
                }
            }

            Session::forget('cart');

            DB::commit();

            return redirect()->route('checkout.success', $order->order_number)
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process order: ' . $e->getMessage());
        }
    }

    public function success($orderNumber)
    {
        $order = Order::with('items.product')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('pages.checkout-success', compact('order'));
    }
}