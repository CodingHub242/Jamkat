<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('customer', 'items.product', 'items.service');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn($cq) => $cq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        
        return view('admin.orders.create', compact('customers', 'products', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,refunded',
            'payment_status' => 'required|in:pending,partial,paid,failed,refunded',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'billing_address' => 'nullable|array',
            'shipping_address' => 'nullable|array',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:product,service',
            'items.*.id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.selected_attributes' => 'nullable|array',
        ]);

        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        
        DB::transaction(function () use ($validated, $orderNumber) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_id' => $validated['customer_id'],
                'status' => $validated['status'],
                'payment_status' => $validated['payment_status'],
                'subtotal' => $validated['subtotal'],
                'tax' => $validated['tax'] ?? 0,
                'shipping' => $validated['shipping'] ?? 0,
                'discount' => $validated['discount'] ?? 0,
                'total' => $validated['total'],
                'currency' => $validated['currency'] ?? 'GHS',
                'billing_address' => $validated['billing_address'] ?? null,
                'shipping_address' => $validated['shipping_address'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                if ($item['type'] === 'product') {
                    $product = Product::findOrFail($item['id']);
                    $order->items()->create([
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'description' => $product->short_description,
                        'unit_price' => $item['unit_price'],
                        'quantity' => $item['quantity'],
                        'total' => $item['unit_price'] * $item['quantity'],
                        'selected_attributes' => $item['selected_attributes'] ?? null,
                    ]);
                    
                    if ($product->track_inventory) {
                        $product->decrement('stock_quantity', $item['quantity']);
                    }
                } else {
                    $service = Service::findOrFail($item['id']);
                    $order->items()->create([
                        'service_id' => $service->id,
                        'name' => $service->name,
                        'description' => $service->short_description,
                        'unit_price' => $item['unit_price'],
                        'quantity' => $item['quantity'],
                        'total' => $item['unit_price'] * $item['quantity'],
                    ]);
                }
            }

            if ($validated['payment_status'] === 'paid') {
                $order->update(['confirmed_at' => now()]);
            }
            if ($validated['status'] === 'confirmed') {
                $order->update(['confirmed_at' => now()]);
            }
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load('customer', 'items.product.category', 'items.service.category');
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load('items.product', 'items.service');
        $customers = Customer::where('status', 'active')->orderBy('name')->get();
        return view('admin.orders.edit', compact('order', 'customers'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,refunded',
            'payment_status' => 'required|in:pending,partial,paid,failed,refunded',
            'shipping' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'admin_notes' => 'nullable|string',
            'billing_address' => 'nullable|array',
            'shipping_address' => 'nullable|array',
        ]);

        $oldStatus = $order->status;
        $oldPaymentStatus = $order->payment_status;

        $order->update($validated);

        // Auto-set timestamps
        if ($oldStatus !== 'confirmed' && $order->status === 'confirmed') {
            $order->update(['confirmed_at' => now()]);
        }
        if ($oldStatus !== 'shipped' && $order->status === 'shipped') {
            $order->update(['shipped_at' => now()]);
        }
        if ($oldStatus !== 'delivered' && $order->status === 'delivered') {
            $order->update(['delivered_at' => now()]);
        }
        if ($oldPaymentStatus !== 'paid' && $order->payment_status === 'paid') {
            $order->update(['confirmed_at' => $order->confirmed_at ?? now()]);
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        // Restore inventory for product items
        foreach ($order->items as $item) {
            if ($item->product && $item->product->track_inventory) {
                $item->product->increment('stock_quantity', $item->quantity);
            }
        }

        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}