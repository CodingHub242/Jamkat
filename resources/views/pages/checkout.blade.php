@extends('layouts.layout')

@section('title', 'Checkout | Jamkat Technology Home')

@section('description', 'Complete your purchase securely.')

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / <a href="{{ route('cart.index') }}">Cart</a> / Checkout
                </div>

                <span class="eyebrow">Secure Checkout</span>

                <h1>Complete Your Order</h1>

                <p>Fill in your details below to place your order.</p>

            </div>
        </section>

        <!-- Checkout Section -->
        <section class="section">
            <div class="container">
                @if(session('error'))
                    <div class="alert alert-error" data-reveal>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                    @csrf

                    <div class="checkout-layout">
                        <!-- Billing & Shipping Form -->
                        <div class="checkout-form-section">
                            <!-- Contact Information -->
                            <div class="form-section" data-reveal>
                                <h3>Contact Information</h3>
                                <div class="form-grid">
                                    <div class="field">
                                        <label for="email">Email Address <span class="required">*</span></label>
                                        <input type="email" id="email" name="email" required 
                                               value="{{ old('email', $customer->email ?? '') }}"
                                               placeholder="you@example.com">
                                    </div>
                                    <div class="field">
                                        <label for="phone">Phone Number <span class="required">*</span></label>
                                        <input type="tel" id="phone" name="phone" required 
                                               value="{{ old('phone', $customer->phone ?? '') }}"
                                               placeholder="+233 XX XXX XXXX">
                                    </div>
                                </div>
                            </div>

                            <!-- Personal Information -->
                            <div class="form-section" data-reveal>
                                <h3>Personal Information</h3>
                                <div class="form-grid">
                                    <div class="field">
                                        <label for="first_name">First Name <span class="required">*</span></label>
                                        <input type="text" id="first_name" name="first_name" required 
                                               value="{{ old('first_name', explode(' ', $customer->name ?? '')[0] ?? '') }}"
                                               placeholder="John">
                                    </div>
                                    <div class="field">
                                        <label for="last_name">Last Name <span class="required">*</span></label>
                                        <input type="text" id="last_name" name="last_name" required 
                                               value="{{ old('last_name', explode(' ', $customer->name ?? '')[1] ?? '') }}"
                                               placeholder="Doe">
                                    </div>
                                </div>
                            </div>

                            <!-- Shipping Address -->
                            <div class="form-section" data-reveal>
                                <h3>Shipping Address</h3>
                                <div class="form-grid">
                                    <div class="field full">
                                        <label for="address">Address <span class="required">*</span></label>
                                        <input type="text" id="address" name="address" required 
                                               value="{{ old('address', $customer->address ?? '') }}"
                                               placeholder="House number, street name, landmark">
                                    </div>
                                    <div class="field">
                                        <label for="city">City/Town <span class="required">*</span></label>
                                        <input type="text" id="city" name="city" required 
                                               value="{{ old('city') }}" placeholder="Accra">
                                    </div>
                                    <div class="field">
                                        <label for="region">Region <span class="required">*</span></label>
                                        <select id="region" name="region" required>
                                            <option value="">Select Region</option>
                                            <option value="Greater Accra" {{ old('region') === 'Greater Accra' ? 'selected' : '' }}>Greater Accra</option>
                                            <option value="Ashanti" {{ old('region') === 'Ashanti' ? 'selected' : '' }}>Ashanti</option>
                                            <option value="Western" {{ old('region') === 'Western' ? 'selected' : '' }}>Western</option>
                                            <option value="Eastern" {{ old('region') === 'Eastern' ? 'selected' : '' }}>Eastern</option>
                                            <option value="Northern" {{ old('region') === 'Northern' ? 'selected' : '' }}>Northern</option>
                                            <option value="Volta" {{ old('region') === 'Volta' ? 'selected' : '' }}>Volta</option>
                                            <option value="Central" {{ old('region') === 'Central' ? 'selected' : '' }}>Central</option>
                                            <option value="Upper East" {{ old('region') === 'Upper East' ? 'selected' : '' }}>Upper East</option>
                                            <option value="Upper West" {{ old('region') === 'Upper West' ? 'selected' : '' }}>Upper West</option>
                                            <option value="Bono" {{ old('region') === 'Bono' ? 'selected' : '' }}>Bono</option>
                                            <option value="Bono East" {{ old('region') === 'Bono East' ? 'selected' : '' }}>Bono East</option>
                                            <option value="Ahafo" {{ old('region') === 'Ahafo' ? 'selected' : '' }}>Ahafo</option>
                                            <option value="North East" {{ old('region') === 'North East' ? 'selected' : '' }}>North East</option>
                                            <option value="Savannah" {{ old('region') === 'Savannah' ? 'selected' : '' }}>Savannah</option>
                                            <option value="Oti" {{ old('region') === 'Oti' ? 'selected' : '' }}>Oti</option>
                                            <option value="Western North" {{ old('region') === 'Western North' ? 'selected' : '' }}>Western North</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Notes -->
                            <div class="form-section" data-reveal>
                                <h3>Order Notes (Optional)</h3>
                                <div class="field full">
                                    <label for="notes">Special instructions for delivery</label>
                                    <textarea id="notes" name="notes" rows="3" placeholder="e.g., Call before delivery, leave at reception, etc.">{{ old('notes') }}</textarea>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div class="form-section" data-reveal>
                                <h3>Payment Method</h3>
                                <div class="payment-options">
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} required>
                                        <div class="payment-option-content">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                                                <line x1="1" y1="10" x2="23" y2="10"/>
                                            </svg>
                                            <div>
                                                <strong>Cash on Delivery</strong>
                                                <small>Pay when your order arrives</small>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="mobile_money" {{ old('payment_method') === 'mobile_money' ? 'checked' : '' }}>
                                        <div class="payment-option-content">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"/>
                                                <line x1="12" y1="18" x2="12.01" y2="18"/>
                                            </svg>
                                            <div>
                                                <strong>Mobile Money (MoMo)</strong>
                                                <small>Pay via MTN MoMo, Vodafone Cash, or AirtelTigo Money</small>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}>
                                        <div class="payment-option-content">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="2" y="3" width="20" height="18" rx="2" ry="2"/>
                                                <line x1="9" y1="9" x2="15" y2="15"/>
                                                <line x1="9" y1="15" x2="15" y2="9"/>
                                            </svg>
                                            <div>
                                                <strong>Bank Transfer</strong>
                                                <small>Transfer to our bank account (details provided after order)</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Terms & Submit -->
                            <div class="form-section" data-reveal>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="terms" required>
                                    <span class="checkmark"></span>
                                    I agree to the <a href="#" target="_blank">Terms & Conditions</a> and <a href="#" target="_blank">Privacy Policy</a>
                                </label>
                                
                                <button type="submit" class="btn btn-primary btn-block btn-lg place-order-btn">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    Place Order - GH₵ {{ number_format($totals['total'], 2) }}
                                </button>
                            </div>
                        </div>

                        <!-- Order Summary Sidebar -->
                        <aside class="checkout-summary">
                            <div class="summary-card sticky-summary">
                                <h3>Order Summary</h3>
                                
                                <div class="summary-items">
                                    @foreach($cartItems as $item)
                                        <div class="summary-item">
                                            <div class="item-info">
                                                <img src="{{ $item['product']->thumbnail ? asset('storage/' . $item['product']->thumbnail) : ($item['product']->images && count($item['product']->images) > 0 ? asset('storage/' . $item['product']->images[0]) : asset('assets/workshop.jpg')) }}" alt="{{ $item['product']->name }}" class="item-thumb">
                                                <div>
                                                    <span class="item-name">{{ $item['product']->name }}</span>
                                                    <span class="item-qty">× {{ $item['quantity'] }}</span>
                                                </div>
                                            </div>
                                            <span class="item-price">GH₵ {{ number_format($item['total'], 2) }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <hr class="summary-divider">

                                <div class="summary-row">
                                    <span>Subtotal</span>
                                    <span>GH₵ {{ number_format($totals['subtotal'], 2) }}</span>
                                </div>

                                <div class="summary-row">
                                    <span>Shipping</span>
                                    <span>{{ $totals['shipping'] > 0 ? 'GH₵ ' . number_format($totals['shipping'], 2) : 'Free' }}</span>
                                </div>

                                <div class="summary-row">
                                    <span>Tax (5%)</span>
                                    <span>GH₵ {{ number_format($totals['tax'], 2) }}</span>
                                </div>

                                <hr class="summary-divider">

                                <div class="summary-row total">
                                    <span>Total</span>
                                    <span>GH₵ {{ number_format($totals['total'], 2) }}</span>
                                </div>

                                <p class="secure-checkout">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                                    </svg>
                                    Secure checkout • SSL encrypted
                                </p>
                            </div>
                        </aside>
                    </div>
                </form>
            </div>
        </section>

    @endSection

@push('scripts')
<script>
    // Form validation
    document.getElementById('checkout-form')?.addEventListener('submit', function(e) {
        const btn = this.querySelector('.place-order-btn');
        const originalHTML = btn.innerHTML;
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Processing...';
    });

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