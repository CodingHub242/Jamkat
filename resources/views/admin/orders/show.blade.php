@extends('dashboard.layout')

@section('title', $order->order_number)
@section('page-title', 'Order Details')

@push('styles')
<style>
    .order-detail-page .detail-heading {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        margin-bottom:22px;
    }

    .order-detail-page .detail-heading h2 {
        margin:0 0 6px;
        font-size:23px;
    }

    .order-detail-page .detail-heading p {
        margin:0;
        font-size:12px;
        color:var(--muted);
    }

    .order-detail-page .heading-actions {
        display:flex;
        align-items:center;
        gap:9px;
        flex-wrap:wrap;
    }

    .order-detail-page .detail-layout {
        display:grid;
        grid-template-columns:minmax(0,1fr) 330px;
        gap:18px;
        align-items:start;
    }

    .order-detail-page .panel {
        margin-bottom:18px;
    }

    .order-detail-page .panel:last-child {
        margin-bottom:0;
    }

    .order-detail-page .panel-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding-bottom:15px;
        margin-bottom:15px;
        border-bottom:1px solid var(--line);
    }

    .order-detail-page .panel-heading h3 {
        margin:0;
        font-size:14px;
    }

    .order-detail-page .panel-heading span {
        font-size:11px;
        color:var(--muted);
    }

    .order-detail-page .dash-table {
        width:100%;
        border-collapse:collapse;
        min-width:500px;
    }

    .order-detail-page .dash-table th {
        text-align:left;
        padding:11px;
        font-size:10px;
        text-transform:uppercase;
        letter-spacing:.4px;
        color:var(--muted);
        background:var(--paper);
    }

    .order-detail-page .dash-table td {
        padding:13px 11px;
        border-bottom:1px solid var(--line);
        font-size:12px;
    }

    .order-detail-page .dash-table tr:last-child td {
        border-bottom:0;
    }

    .order-detail-page .summary-row {
        display:flex;
        justify-content:space-between;
        gap:12px;
        margin-bottom:13px;
        font-size:12px;
    }

    .order-detail-page .summary-row.total {
        border-top:1px solid var(--line);
        padding-top:15px;
        margin-top:15px;
        font-size:16px;
        font-weight:700;
        color:var(--ink);
    }

    .order-detail-page .summary-label {
        color:var(--muted);
    }

    .order-detail-page .detail-block {
        border-top:1px solid var(--line);
        padding-top:15px;
        margin-top:15px;
    }

    .order-detail-page .detail-block h4 {
        margin:0 0 9px;
        font-size:12px;
        font-weight:700;
    }

    .order-detail-page .detail-block p,
    .order-detail-page .detail-block address {
        margin:0;
        color:var(--muted);
        font-size:12px;
        line-height:1.8;
        font-style:normal;
        overflow-wrap:anywhere;
    }

    .order-detail-page .timeline {
        position:relative;
        padding-left:24px;
    }

    .order-detail-page .timeline:before {
        content:"";
        position:absolute;
        left:5px;
        top:5px;
        bottom:15px;
        width:1px;
        background:var(--line);
    }

    .order-detail-page .timeline-event {
        position:relative;
        padding-bottom:23px;
    }

    .order-detail-page .timeline-event:last-child {
        padding-bottom:0;
    }

    .order-detail-page .timeline-dot {
        position:absolute;
        left:-24px;
        top:3px;
        width:11px;
        height:11px;
        border-radius:50%;
        background:#fff;
        border:2px solid var(--line);
    }

    .order-detail-page .timeline-event.completed .timeline-dot {
        background:var(--orange);
        border-color:var(--orange);
    }

    .order-detail-page .timeline-event strong {
        font-size:12px;
    }

    .order-detail-page .timeline-event small {
        display:block;
        margin-top:4px;
        font-size:10px;
        color:var(--muted);
    }

    .order-detail-page .timeline-event:not(.completed) strong {
        color:var(--muted);
        font-weight:500;
    }

    .order-detail-page .note-box {
        padding:14px;
        border:1px solid var(--line);
        border-radius:8px;
        margin-top:12px;
    }

    .order-detail-page .note-box h4 {
        margin:0 0 7px;
        font-size:12px;
    }

    .order-detail-page .note-box p {
        margin:0;
        font-size:12px;
        line-height:1.6;
        overflow-wrap:anywhere;
    }

    .order-detail-page .admin-note {
        background:rgba(255,138,24,.07);
        border-color:rgba(255,138,24,.3);
    }

    .order-detail-page .admin-note h4 {
        color:var(--orange);
    }

    @media(max-width:900px) {
        .order-detail-page .detail-layout {
            grid-template-columns:1fr;
        }
    }

    @media(max-width:600px) {
        .order-detail-page .detail-heading {
            flex-direction:column;
        }

        .order-detail-page .heading-actions {
            width:100%;
        }
    }
</style>
@endpush

@section('content')

<div class="order-detail-page">

    <div class="detail-heading">

        <div>
            <h2>{{ $order->order_number }}</h2>

            <p>
                Order placed {{ $order->created_at->format('F d, Y \a\t H:i') }}
            </p>

            <div style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap;">

                <span class="badge badge-{{ badge_class($order->status) }}">
                    {{ ucfirst($order->status) }}
                </span>

                <span class="badge badge-{{ badge_class($order->payment_status) }}">
                    Payment: {{ ucfirst($order->payment_status) }}
                </span>

            </div>
        </div>

        <div class="heading-actions">

            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-outline btn-sm">
                Back to Orders
            </a>

            <a href="{{ route('admin.orders.edit', $order) }}"
               class="btn btn-primary btn-sm">
                Edit Order
            </a>

        </div>

    </div>

    <div class="detail-layout">

        {{-- Main order information --}}

        <div>

            <div class="panel">

                <div class="panel-heading">
                    <h3>Order Items</h3>
                    <span>{{ $order->items->count() }} item(s)</span>
                </div>

                <div style="overflow-x:auto;">

                    <table class="dash-table">

                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Type</th>
                                <th>Quantity</th>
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
                                            <div class="muted" style="font-size:10px;margin-top:5px;">
                                                @foreach($item->selected_attributes as $key => $value)
                                                    <span>{{ $key }}: {{ $value }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge badge-{{ $item->product_id ? 'paid' : 'cancelled' }}">
                                            {{ $item->product_id ? 'Product' : 'Service' }}
                                        </span>
                                    </td>

                                    <td>{{ $item->quantity }}</td>

                                    <td style="white-space:nowrap;">
                                        GH₵ {{ number_format($item->unit_price, 2) }}
                                    </td>

                                    <td style="white-space:nowrap;font-weight:700;">
                                        GH₵ {{ number_format($item->total, 2) }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Order timeline --}}

            <div class="panel">

                <div class="panel-heading">
                    <h3>Order Timeline</h3>
                </div>

                @php
                    $timeline = [
                        ['Order Placed', $order->created_at, true],
                        [
                            'Payment ' . ucfirst($order->payment_status),
                            $order->payment_status !== 'pending' ? $order->updated_at : null,
                            $order->payment_status !== 'pending'
                        ],
                        ['Confirmed', $order->confirmed_at, (bool)$order->confirmed_at],
                        [
                            'Processing',
                            $order->status === 'processing' ? $order->updated_at : null,
                            $order->status === 'processing'
                        ],
                        ['Shipped', $order->shipped_at, (bool)$order->shipped_at],
                        ['Delivered', $order->delivered_at, (bool)$order->delivered_at],
                    ];
                @endphp

                <div class="timeline">

                    @foreach($timeline as $event)

                        <div class="timeline-event {{ $event[2] ? 'completed' : '' }}">

                            <span class="timeline-dot"></span>

                            <strong>{{ $event[0] }}</strong>

                            <small>
                                {{ $event[1] ? $event[1]->format('M d, Y H:i') : 'Pending' }}
                            </small>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

        {{-- Order summary and customer --}}

        <div>

            <div class="panel">

                <div class="panel-heading">
                    <h3>Financial Summary</h3>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span>GH₵ {{ number_format($order->subtotal, 2) }}</span>
                </div>

                @if($order->discount > 0)

                    <div class="summary-row">
                        <span class="summary-label">Discount</span>
                        <span style="color:var(--orange);">
                            -GH₵ {{ number_format($order->discount, 2) }}
                        </span>
                    </div>

                @endif

                <div class="summary-row">
                    <span class="summary-label">Shipping</span>
                    <span>GH₵ {{ number_format($order->shipping, 2) }}</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Tax</span>
                    <span>GH₵ {{ number_format($order->tax, 2) }}</span>
                </div>

                <div class="summary-row total">
                    <span>Total</span>
                    <span>GH₵ {{ number_format($order->total, 2) }}</span>
                </div>

            </div>

            <div class="panel">

                <div class="panel-heading">
                    <h3>Customer Information</h3>
                </div>

                <strong style="font-size:14px;">
                    {{ $order->customer->name ?? 'N/A' }}
                </strong>

                <div class="muted" style="font-size:11px;line-height:1.9;margin-top:8px;">
                    {{ $order->customer->email ?? '—' }}<br>
                    {{ $order->customer->phone ?? '—' }}
                </div>

            </div>

            @if($order->billing_address)

                <div class="panel">

                    <div class="panel-heading">
                        <h3>Billing Address</h3>
                    </div>

                    <address class="detail-block" style="border:0;padding:0;margin:0;">
                        {{ $order->billing_address['name'] ?? '' }}<br>
                        {{ $order->billing_address['address'] ?? '' }}<br>
                        {{ $order->billing_address['city'] ?? '' }},
                        {{ $order->billing_address['region'] ?? '' }}<br>
                        {{ $order->billing_address['phone'] ?? '' }}
                    </address>

                </div>

            @endif

            @if($order->shipping_address && $order->shipping_address != $order->billing_address)

                <div class="panel">

                    <div class="panel-heading">
                        <h3>Shipping Address</h3>
                    </div>

                    <address class="detail-block" style="border:0;padding:0;margin:0;">
                        {{ $order->shipping_address['name'] ?? '' }}<br>
                        {{ $order->shipping_address['address'] ?? '' }}<br>
                        {{ $order->shipping_address['city'] ?? '' }},
                        {{ $order->shipping_address['region'] ?? '' }}<br>
                        {{ $order->shipping_address['phone'] ?? '' }}
                    </address>

                </div>

            @endif

            @if($order->notes || $order->admin_notes)

                <div class="panel">

                    <div class="panel-heading">
                        <h3>Order Notes</h3>
                    </div>

                    @if($order->notes)

                        <div class="note-box">
                            <h4>Customer Notes</h4>
                            <p>{{ $order->notes }}</p>
                        </div>

                    @endif

                    @if($order->admin_notes)

                        <div class="note-box admin-note">
                            <h4>Internal Admin Notes</h4>
                            <p>{{ $order->admin_notes }}</p>
                        </div>

                    @endif

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
