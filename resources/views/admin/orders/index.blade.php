@extends('dashboard.layout')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Sales</span>
            <h2>Orders</h2>
            <p>Manage customer orders.</p>
        </div>
        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">+ Create Order</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="search" name="search" placeholder="Search orders..." value="{{ request('search') }}">
            <select name="status">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
            </select>
            <select name="payment_status">
                <option value="">All Payment</option>
                <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partial</option>
                <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}">
            <input type="date" name="date_to" value="{{ request('date_to') }}">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>

        @if($orders->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No orders found.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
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
                                <td>
                                    {{ $order->customer->name ?? 'N/A' }}
                                    <br><small class="muted">{{ $order->customer->email ?? '' }}</small>
                                </td>
                                <td class="muted">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                <td>{{ $order->items->count() }} item(s)</td>
                                <td>GH₵ {{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ badge_class($order->status) }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ badge_class($order->payment_status) }}">{{ ucfirst($order->payment_status) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">View</a>
                                    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);margin-left:4px;">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        @endif
    </div>
@endsection