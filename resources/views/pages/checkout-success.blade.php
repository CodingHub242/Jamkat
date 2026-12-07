@extends('layouts.layout')

@section('title', 'Order Confirmed | Jamkat Technology Home')

@section('description', 'Your order has been placed successfully.')

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / Order Confirmed
                </div>

                <span class="eyebrow">Thank you!</span>

                <h1>Order Confirmed</h1>

                <p>Your order has been placed successfully. We'll contact you soon.</p>

            </div>
        </section>

        <!-- Success Section -->
        <section class="section">
            <div class="container">
                <div class="success-card" data-reveal>
                    <div class="success-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                    <h2>Thank you for your order!</h2>
                    <p class="order-number">Order Number: <strong>{{ $order->order_number }}</strong></p>
                    <p>A confirmation has been sent to <strong>{{ $order->billing_address['email'] ?? 'your email' }}</strong></p>
                </div>

                <div class="order-details-grid" style="margin-top: 40px;">
                    <!-- Order Summary -->
                    <div class="panel" data-reveal>
                        <h3 style="margin:0 0 16px;">Order Summary</h3>
                        
                        <div style="overflow-x:auto;">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item->name }}</strong>
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>GH₵ {{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--line);">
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
                    </div>

                    <!-- Shipping Address -->
                    <div class="panel" data-reveal style="height:fit-content;">
                        <h3 style="margin:0 0 16px;">Shipping Address</h3>
                        <address style="font-style:normal;line-height:1.8;color:var(--muted);">
                            {{ $order->shipping_address['name'] ?? '' }}<br>
                            {{ $order->shipping_address['phone'] ?? '' }}<br>
                            {{ $order->shipping_address['address'] ?? '' }}<br>
                            {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['region'] ?? '' }}<br>
                            Ghana
                        </address>

                        <div style="margin-top:24px;padding-top:16px;border-top:1px solid var(--line);">
                            <h4 style="margin:0 0 12px;">Payment Method</h4>
                            <p class="muted" style="margin:0;text-transform:capitalize;">{{ $order->payment_method ?? 'Cash on Delivery' }}</p>
                        </div>

                        <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--line);">
                            <h4 style="margin:0 0 12px;">Order Status</h4>
                            <span class="badge badge-pending" style="font-size:13px;padding:8px 16px;">{{ ucfirst($order->status) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="next-steps" data-reveal style="margin-top:40px;">
                    <h3>What happens next?</h3>
                    <div class="steps">
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <strong>Order Confirmation</strong>
                                <p>We've received your order and will review it shortly.</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <strong>Processing</strong>
                                <p>Our team will prepare your items and contact you to confirm delivery details.</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <strong>Delivery</strong>
                                <p>Your order will be delivered to the address provided. Pay on delivery if you chose Cash on Delivery.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="action-buttons" style="margin-top:40px;text-align:center;">
                    <a href="{{ route('shop') }}" class="btn btn-primary">Continue Shopping</a>
                    @if(auth()->guard('web')->check())
                        <a href="{{ route('customer.orders') }}" class="btn btn-outline" style="margin-left:12px;">View My Orders</a>
                    @endif
                </div>
            </div>
        </section>

    @endSection

@push('scripts')
<script>
    // Initialize cart count on load
    fetch('{{ route("cart.count") }}')
        .then(r => r.json())
        .then(data => {
            const badge = document.querySelector('.cart-count');
            if (badge) {
                badge.textContent = data.count;
                badge.style.display = data.count > 0 ? 'flex' : 'none';
            }
        });
</script>
@endsection