@extends('dashboard.layout')

@section('title', $order->order_number)
@section('page-title', $order->order_number)

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Order</span>
            <h2>{{ $order->order_number }}</h2>
            <p class="muted">Placed on {{ $order->created_at->format('F d, Y \a\t H:i') }}</p>
        </div>
        <div style="display:flex;gap:12px;align-items:center;">
            <span class="badge badge-{{ badge_class($order->status) }}" style="font-size:13px;padding:8px 16px;">{{ ucfirst($order->status) }}</span>
            <span class="badge badge-{{ badge_class($order->payment_status) }}" style="font-size:13px;padding:8px 16px;">{{ ucfirst($order->payment_status) }}</span>
        </div>
    </div>

    <div class="dash-grid" style="grid-template-columns: 1fr 380px;">
        <div class="panel">
            <h3 style="margin:0 0 16px;">Order Items</h3>
            
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->name }}</strong>
                                    @if($item->selected_attributes && count($item->selected_attributes))
                                        <div class="muted" style="font-size:12px;">
                                            @foreach($item->selected_attributes as $key => $value)
                                                <span>{{ $key }}: {{ $value }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $item->product_id ? 'paid' : 'cancelled' }}" style="font-size:11px;">
                                        {{ $item->product_id ? 'Product' : 'Service' }}
                                    </span>
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>GH₵ {{ number_format($item->unit_price, 2) }}</td>
                                <td>GH₵ {{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:24px;padding-top:16px;border-top:1px solid var(--line);">
                <h3 style="margin:0 0 16px;">Timeline</h3>
                <div style="position:relative;padding-left:20px;">
                    <div style="position:absolute;left:6px;top:0;bottom:0;width:2px;background:var(--line);"></div>
                    
                    @php
                        $timeline = [
                            ['Order Placed', $order->created_at, true],
                            ['Payment ' . ucfirst($order->payment_status), $order->payment_status !== 'pending' ? $order->updated_at : null, $order->payment_status !== 'pending'],
                            ['Confirmed', $order->confirmed_at, (bool)$order->confirmed_at],
                            ['Processing', $order->status === 'processing' ? $order->updated_at : null, $order->status === 'processing'],
                            ['Shipped', $order->shipped_at, (bool)$order->shipped_at],
                            ['Delivered', $order->delivered_at, (bool)$order->delivered_at],
                        ];
                    @endphp
                    
                    @foreach($timeline as $index => $event)
                        <div style="position:relative;padding-bottom:24px;">
                            <div style="position:absolute;left:-20px;top:4px;width:12px;height:12px;border-radius:50%;border:2px solid var(--line);background:#fff;{{ $event[2] ? 'background:var(--orange);border-color:var(--orange);' : '' }}"></div>
                            <div style="{{ !$event[2] ? 'color:var(--muted);' : '' }}">
                                <strong>{{ $event[0] }}</strong>
                                @if($event[1])
                                    <div class="muted" style="font-size:13px;">{{ $event[1]->format('M d, Y H:i') }}</div>
                                @else
                                    <div class="muted" style="font-size:13px;">Pending</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="panel" style="height:fit-content;position:sticky;top:100px;">
            <h3 style="margin:0 0 16px;">Order Summary</h3>
            
            <div style="margin-bottom:16px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span>Subtotal</span>
                    <span>GH₵ {{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->discount > 0)
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;color:var(--orange);">
                        <span>Discount</span>
                        <span>-GH₵ {{ number_format($order->discount, 2) }}</span>
                    </div>
                @endif
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span>Shipping</span>
                    <span>GH₵ {{ number_format($order->shipping, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span>Tax</span>
                    <span>GH₵ {{ number_format($order->tax, 2) }}</span>
                </div>
                <hr style="margin:12px 0;border-color:var(--line);">
                <div style="display:flex;justify-content:space-between;font-weight:700;font-size:18px;">
                    <span>Total</span>
                    <span>GH₵ {{ number_format($order->total, 2) }}</span>
                </div>
            </div>
            
            <div style="border-top:1px solid var(--line);padding-top:16px;margin-bottom:16px;">
                <h4 style="margin:0 0 8px;">Customer</h4>
                <div class="muted" style="font-size:13px;line-height:1.6;">
                    <strong>{{ $order->customer->name }}</strong><br>
                    {{ $order->customer->email }}<br>
                    {{ $order->customer->phone ?? '—' }}
                </div>
            </div>

            @if($order->billing_address)
                <div style="border-top:1px solid var(--line);padding-top:16px;margin-bottom:16px;">
                    <h4 style="margin:0 0 8px;">Billing Address</h4>
                    <address class="muted" style="font-style:normal;font-size:13px;line-height:1.6;">
                        {{ $order->billing_address['name'] ?? '' }}<br>
                        {{ $order->billing_address['address'] ?? '' }}<br>
                        {{ $order->billing_address['city'] ?? '' }}, {{ $order->billing_address['region'] ?? '' }}<br>
                        {{ $order->billing_address['phone'] ?? '' }}
                    </address>
                </div>
            @endif

            @if($order->shipping_address && ($order->shipping_address != $order->billing_address))
                <div style="border-top:1px solid var(--line);padding-top:16px;margin-bottom:16px;">
                    <h4 style="margin:0 0 8px;">Shipping Address</h4>
                    <address class="muted" style="font-style:normal;font-size:13px;line-height:1.6;">
                        {{ $order->shipping_address['name'] ?? '' }}<br>
                        {{ $order->shipping_address['address'] ?? '' }}<br>
                        {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['region'] ?? '' }}<br>
                        {{ $order->shipping_address['phone'] ?? '' }}
                    </address>
                </div>
            @endif

            @if($order->notes)
                <div style="background:var(--paper);padding:16px;border-radius:12px;margin-bottom:16px;">
                    <h4 style="margin:0 0 8px;">Notes</h4>
                    <p class="muted" style="margin:0;font-size:13px;">{{ $order->notes }}</p>
                </div>
            @endif

            @if($order->admin_notes)
                <div style="background:rgba(255,138,24,.1);padding:16px;border-radius:12px;border:1px solid var(--orange);">
                    <h4 style="margin:0 0 8px;color:var(--orange);">Admin Notes</h4>
                    <p style="margin:0;font-size:13px;">{{ $order->admin_notes }}</p>
                </div>
            @endif

            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline" style="width:100%;text-align:center;margin-top:16px;color:var(--ink);border-color:var(--line);">Back to Orders</a>
        </div>
    </div>
@endsection