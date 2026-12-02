@extends('dashboard.layout')

@section('title', 'Customer Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Stats Cards --}}
    <div class="stat-grid">
        <article class="card stat-card" data-reveal>
            <div class="stat-top">
                <div class="stat-icon">▤</div>
            </div>
            <div class="stat-value">{{ $stats['total_orders'] }}</div>
            <div class="stat-label">Total Orders</div>
        </article>
        
        <article class="card stat-card" data-reveal>
            <div class="stat-top">
                <div class="stat-icon">⏳</div>
            </div>
            <div class="stat-value">{{ $stats['pending_orders'] }}</div>
            <div class="stat-label">Pending Orders</div>
        </article>
        
        <article class="card stat-card" data-reveal>
            <div class="stat-top">
                <div class="stat-icon">✓</div>
            </div>
            <div class="stat-value">{{ $stats['completed_orders'] }}</div>
            <div class="stat-label">Completed Orders</div>
        </article>
        
        <article class="card stat-card" data-reveal>
            <div class="stat-top">
                <div class="stat-icon">💰</div>
            </div>
            <div class="stat-value">GH₵ {{ number_format($stats['total_spent'], 2) }}</div>
            <div class="stat-label">Total Spent</div>
        </article>
    </div>

    {{-- Recent Orders --}}
    <div class="dash-grid" style="grid-template-columns: 1fr;">
        <div class="panel">
            <div class="panel-head">
                <h3>Recent Orders</h3>
                <a href="{{ route('customer.orders') }}">View all →</a>
            </div>
            
            @if($recentOrders->isEmpty())
                <p class="muted" style="text-align:center;padding:40px;">No orders yet. <a href="{{ route('shop') }}">Start shopping</a></p>
            @else
                <div style="overflow-x:auto;">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td class="muted">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td>{{ $order->items->count() }} item(s)</td>
                                    <td>GH₵ {{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ badge_class($order->status) }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ badge_class($order->payment_status) }}">{{ ucfirst($order->payment_status) }}</span>
                                </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="panel" style="margin-top: 24px;">
        <div class="panel-head">
            <h3>Quick Actions</h3>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="{{ route('customer.orders') }}" class="btn btn-outline" style="flex:1;min-width:180px;text-align:center;">
                View All Orders
            </a>
            <a href="{{ route('customer.services') }}" class="btn btn-outline" style="flex:1;min-width:180px;text-align:center;">
                Browse Services
            </a>
            <a href="{{ route('customer.profile') }}" class="btn btn-outline" style="flex:1;min-width:180px;text-align:center;">
                Edit Profile
            </a>
            <a href="{{ route('shop') }}" class="btn btn-primary" style="flex:1;min-width:180px;text-align:center;">
                Shop Products
            </a>
        </div>
    </div>
@endsection