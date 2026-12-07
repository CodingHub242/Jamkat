@extends('layouts.layout')

@section('title', 'Shopping Cart | Jamkat Technology Home')

@section('description', 'Review your shopping cart and proceed to checkout.')

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / <a href="{{ route('shop') }}">Shop</a> / Cart
                </div>

                <span class="eyebrow">Your Cart</span>

                <h1>Shopping Cart</h1>

                <p>Review your items before proceeding to checkout.</p>

            </div>
        </section>

        <!-- Cart Section -->
        <section class="section">
            <div class="container">
                @if($cartItems->isEmpty())
                    <div class="empty-cart" data-reveal>
                        <svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
                        </svg>
                        <h2>Your cart is empty</h2>
                        <p>Looks like you haven't added any products yet.</p>
                        <a href="{{ route('shop') }}" class="btn btn-primary">Continue Shopping</a>
                    </div>
                @else
                    <div class="cart-layout">
                        <!-- Cart Items -->
                        <div class="cart-items-section">
                            <div class="cart-header">
                                <h2>Cart Items ({{ count($cartItems) }})</h2>
                                <a href="{{ route('cart.clear') }}" class="text-link" onclick="return confirm('Clear all items?')">Clear Cart</a>
                            </div>

                            <div class="cart-items">
                                @foreach($cartItems as $index => $item)
                                    <div class="cart-item" data-product-id="{{ $item['product']->id }}">
                                        <div class="item-image">
                                            @if($item['product']->thumbnail)
                                                <img src="{{ asset('storage/' . $item['product']->thumbnail) }}" alt="{{ $item['product']->name }}">
                                            @elseif($item['product']->images && count($item['product']->images) > 0)
                                                <img src="{{ asset('storage/' . $item['product']->images[0]) }}" alt="{{ $item['product']->name }}">
                                            @else
                                                <img src="{{ asset('assets/workshop.jpg') }}" alt="{{ $item['product']->name }}">
                                            @endif
                                        </div>

                                        <div class="item-details">
                                            <h3 class="item-name">
                                                <a href="{{ route('product.show', $item['product']->slug) }}">{{ $item['product']->name }}</a>
                                            </h3>
                                            @if($item['product']->category)
                                                <span class="item-category">{{ $item['product']->category->name }}</span>
                                            @endif>
                                            <div class="item-price">GH₵ {{ number_format($item['price'], 2) }} each</div>
                                        </div>

                                        <div class="item-quantity">
                                            <label for="qty-{{ $item['product']->id }}" class="sr-only">Quantity</label>
                                            <div class="qty-input">
                                                <button type="button" class="qty-btn minus" onclick="updateQuantity({{ $item['product']->id }}, -1)" aria-label="Decrease quantity">−</button>
                                                <input type="number" id="qty-{{ $item['product']->id }}" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->track_inventory ? $item['product']->stock_quantity : 99 }}" readonly>
                                                <button type="button" class="qty-btn plus" onclick="updateQuantity({{ $item['product']->id }}, 1)" aria-label="Increase quantity">+</button>
                                            </div>
                                        </div>

                                        <div class="item-total">
                                            GH₵ {{ number_format($item['total'], 2) }}
                                        </div>

                                        <div class="item-actions">
                                            <button type="button" class="btn btn-ghost btn-sm remove-btn" onclick="removeItem({{ $item['product']->id }})" aria-label="Remove {{ $item['product']->name }}">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="cart-actions">
                                <a href="{{ route('shop') }}" class="btn btn-outline">← Continue Shopping</a>
                                <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg">Proceed to Checkout →</a>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <aside class="cart-summary">
                            <div class="summary-card">
                                <h3>Order Summary</h3>
                                
                                <div class="summary-row">
                                    <span>Subtotal ({{ count($cartItems) }} items)</span>
                                    <span>GH₵ {{ number_format($subtotal, 2) }}</span>
                                </div>

                                <div class="summary-row">
                                    <span>Shipping</span>
                                    <span>{{ $shipping > 0 ? 'GH₵ ' . number_format($shipping, 2) : 'Free' }}</span>
                                </div>

                                @if($shipping > 0)
                                    <p class="shipping-notice">Add GH₵ {{ number_format(500 - $subtotal, 2) }} more for free shipping!</p>
                                @endif

                                <div class="summary-row">
                                    <span>Tax (5%)</span>
                                    <span>GH₵ {{ number_format($tax, 2) }}</span>
                                </div>

                                <hr class="summary-divider">

                                <div class="summary-row total">
                                    <span>Total</span>
                                    <span>GH₵ {{ number_format($total, 2) }}</span>
                                </div>

                                <p class="secure-notice">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                                    </svg>
                                    Secure checkout
                                </p>

                                <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-block btn-lg">Proceed to Checkout</a>

                                <p class="payment-methods">
                                    <small>We accept:</small>
                                    <span>Cash on Delivery</span>
                                    <span>Mobile Money</span>
                                    <span>Bank Transfer</span>
                                </p>
                            </div>
                        </aside>
                    </div>
                @endif
            </div>
        </section>

    @endSection

@push('scripts')
<script>
    function updateQuantity(productId, delta) {
        const input = document.getElementById('qty-' + productId);
        const max = parseInt(input.max) || 99;
        const min = parseInt(input.min) || 1;
        let val = parseInt(input.value) || 1;
        val = Math.max(min, Math.min(max, val + delta));
        
        if (val === parseInt(input.value)) return;
        
        input.value = val;
        
        fetch('{{ route("cart.update", ":productId") }}'.replace(':productId', productId), {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ quantity: val })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartDisplay();
            }
        });
    }

    function removeItem(productId) {
        if (!confirm('Remove this item from your cart?')) return;
        
        fetch('{{ route("cart.remove", ":productId") }}'.replace(':productId', productId), {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartDisplay();
            }
        });
    }

    function updateCartDisplay() {
        location.reload();
    }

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