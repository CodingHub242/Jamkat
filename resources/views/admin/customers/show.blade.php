@extends('dashboard.layout')

@section('title', $customer->name)
@section('page-title', $customer->name)

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Customer</span>
            <h2>{{ $customer->name }}</h2>
            <p class="muted">Customer since {{ $customer->created_at->format('M d, Y') }}</p>
        </div>
        <div style="display:flex;gap:12px;align-items:center;">
            <span class="badge badge-{{ badge_class($customer->status) }}" style="font-size:13px;padding:8px 16px;">{{ ucfirst($customer->status) }}</span>
            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>

    <div class="dash-grid" style="grid-template-columns: 300px 1fr;">
        <div class="panel">
            <div style="text-align:center;padding:24px 0;">
                @if($customer->avatar)
                    <img src="{{ asset($customer->avatar) }}" alt="{{ $customer->name }}" style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin-bottom:16px;">
                @else
                    <div style="width:120px;height:120px;border-radius:50%;background:var(--orange);color:#111b29;display:flex;align-items:center;justify-content:center;font-size:48px;font-weight:800;margin:0 auto 16px;">
                        {{ strtoupper($customer->name[0]) }}
                    </div>
                @endif
                <h3 style="margin:0 0 4px;">{{ $customer->name }}</h3>
                <p class="muted" style="margin:0 0 16px;">{{ $customer->email }}</p>
                
                <div style="text-align:left;font-size:13px;">
                    <div class="muted">Phone</div>
                    <div>{{ $customer->phone ?? '—' }}</div>
                    <div class="muted" style="margin-top:8px;">Address</div>
                    <div>{{ $customer->address ?? '—' }}</div>
                    <div class="muted" style="margin-top:8px;">DOB</div>
                    <div>{{ $customer->date_of_birth?->format('M d, Y') ?? '—' }}</div>
                    <div class="muted" style="margin-top:8px;">Gender</div>
                    <div>{{ $customer->gender ? ucfirst($customer->gender) : '—' }}</div>
                </div>
            </div>
        </div>

        <div>
            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Account Details</h3>
                <dl style="font-size:13px;">
                    <dt class="muted">User Account</dt>
                    <dd style="margin:0 0 12px;">{{ $customer->user ? $customer->user->name . ' (' . $customer->user->email . ')' : 'No linked account' }}</dd>
                    
                    <dt class="muted">Status</dt>
                    <dd style="margin:0 0 12px;">
                        <span class="badge badge-{{ badge_class($customer->status) }}">{{ ucfirst($customer->status) }}</span>
                    </dd>
                    
                    <dt class="muted">Total Orders</dt>
                    <dd style="margin:0 0 12px;">{{ $customer->orders_count }}</dd>
                    
                    <dt class="muted">Total Spent</dt>
                    <dd style="margin:0 0 12px;font-weight:700;color:var(--orange);">GH₵ {{ number_format($customer->orders_sum_total ?? 0, 2) }}</dd>
                    
                    <dt class="muted">Last Login</dt>
                    <dd style="margin:0 0 12px;">{{ $customer->last_login_at?->format('M d, Y H:i') ?? 'Never' }}</dd>
                    
                    <dt class="muted">Joined</dt>
                    <dd style="margin:0;">{{ $customer->created_at->format('M d, Y H:i') }}</dd>
                </dl>
            </div>

            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Recent Orders</h3>
                @if($customer->orders->isEmpty())
                    <p class="muted" style="text-align:center;padding:20px;">No orders yet</p>
                @else
                    <div style="overflow-x:auto;">
                        <table class="dash-table">
                            <thead>
                                <tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th>Payment</th></tr>
                            </thead>
                            <tbody>
                                @foreach($customer->orders->take(10) as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td class="muted">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td>{{ $order->items->count() }}</td>
                                        <td>GH₵ {{ number_format($order->total, 2) }}</td>
                                        <td><span class="badge badge-{{ $order->status === 'delivered' ? 'paid' : ($order->status === 'cancelled' ? 'cancelled' : 'pending') }}">{{ ucfirst($order->status) }}</span></td>
                                        <td><span class="badge badge-{{ $order->payment_status === 'paid' ? 'paid' : 'pending' }}">{{ ucfirst($order->payment_status) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            @if($customer->preferences && count($customer->preferences))
                <div class="panel">
                    <h3 style="margin:0 0 16px;">Preferences</h3>
                    <ul style="margin:0;padding-left:20px;">
                        @foreach($customer->preferences as $key => $value)
                            <li><strong>{{ $key }}:</strong> {{ is_bool($value) ? ($value ? 'Yes' : 'No') : $value }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
@endsection