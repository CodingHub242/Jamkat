@extends('dashboard.layout')

@section('title', 'My Orders')
@section('page-title', 'Orders')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Orders</span>
            <h2>Order History</h2>
            <p>Track and manage all your orders.</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="panel" style="margin-bottom: 24px;">
        <form method="GET" class="toolbar" style="align-items:flex-end;">
            <div class="field" style="min-width:180px;">
                <label>Status</label>
                <select name="status" style="width:100%;">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            
            <div class="field" style="min-width:180px;">
                <label>Payment Status</label>
                <select name="payment_status" style="width:100%;">
                    <option value="">All Payment</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>
            
            <div class="field" style="min-width:180px;">
                <label>From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" style="width:100%;">
            </div>
            
            <div class="field" style="min-width:180px;">
                <label>To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" style="width:100%;">
            </div>
            
            <button type="submit" class="btn btn-primary btn-sm" style="height:fit-content;">Filter</button>
            <a href="{{ route('customer.orders') }}" class="btn btn-outline btn-sm" style="height:fit-content;color:var(--ink);border-color:var(--line);">Clear</a>
        </form>
    </div>

    {{-- Orders Table --}}
    <div class="panel">
        @if($orders->isEmpty())
            <p class="muted" style="text-align:center;padding:60px;">No orders found.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td class="muted">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    @foreach($order->items->take(2) as $item)
                                        <div>{{ $item->name }} x{{ $item->quantity }}</div>
                                    @endforeach
                                    @if($order->items->count() > 2)
                                        <small class="muted">+{{ $order->items->count() - 2 }} more</small>
                                    @endif
                                </td>
                                <td>GH₵ {{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ badge_class($order->status) }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ badge_class($order->payment_status) }}">{{ ucfirst($order->payment_status) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('customer.order.detail', $order) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            {{ $orders->links() }}
        @endif
    </div>
@endsection