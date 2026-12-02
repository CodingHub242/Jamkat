<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $customer = Auth::user()->customer;
        
        if (!$customer) {
            return redirect()->route('customer.profile.create')
                ->with('error', 'Please complete your profile first.');
        }

        $orders = $customer->orders()
            ->with('items.product', 'items.service')
            ->latest()
            ->paginate(10);

        $stats = [
            'total_orders' => $customer->orders()->count(),
            'pending_orders' => $customer->orders()->where('status', 'pending')->count(),
            'completed_orders' => $customer->orders()->where('status', 'delivered')->count(),
            'total_spent' => $customer->orders()->where('payment_status', 'paid')->sum('total'),
        ];

        $recentOrders = $customer->orders()
            ->with('items.product', 'items.service')
            ->latest()
            ->limit(5)
            ->get();

        return view('customer.dashboard', compact('customer', 'orders', 'stats', 'recentOrders'));
    }

    public function orders(Request $request)
    {
        $customer = Auth::user()->customer;
        
        $query = $customer->orders()->with('items.product', 'items.service');
        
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

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('customer.orders', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        $customer = Auth::user()->customer;
        
        if ($order->customer_id !== $customer->id) {
            abort(403, 'Unauthorized access to this order.');
        }

        $order->load('items.product.category', 'items.service.category');

        return view('customer.order-detail', compact('order'));
    }

    public function profile()
    {
        $customer = Auth::user()->customer;
        
        return view('customer.profile', compact('customer'));
    }

    public function updateProfile(Request $request)
    {
        $customer = Auth::user()->customer;
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
        ]);

        $customer->update($request->only([
            'name', 'email', 'phone', 'date_of_birth', 'gender', 'address'
        ]));

        return back()->with('success', 'Profile updated successfully.');
    }

    public function services()
    {
        $services = Service::active()
            ->with('category')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('type');

        return view('customer.services', compact('services'));
    }
}