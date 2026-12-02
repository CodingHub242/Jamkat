<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerOwnership
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $customer = $user->customer;
        
        if (!$customer) {
            return response()->json(['message' => 'Customer profile not found.'], 404);
        }

        // Check route parameters for customer_id or order_id
        $routeCustomerId = $request->route('customer_id');
        $routeOrderId = $request->route('order_id');

        if ($routeCustomerId && $routeCustomerId != $customer->id) {
            return response()->json(['message' => 'Unauthorized access to customer data.'], 403);
        }

        if ($routeOrderId) {
            $order = \App\Models\Order::find($routeOrderId);
            if (!$order || $order->customer_id != $customer->id) {
                return response()->json(['message' => 'Unauthorized access to order.'], 403);
            }
        }

        return $next($request);
    }
}