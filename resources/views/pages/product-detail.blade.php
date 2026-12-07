@extends('layouts.layout')

@section('title', $product->name . ' | Jamkat Technology Home')

@section('description', $product->short_description ?? Str::limit($product->description, 160))

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / 
                    <a href="{{ route('shop') }}">Shop</a> / 
                    {{ $product->category->name ?? 'Product' }}
                </div>

                <span class="eyebrow">{{ $product->category->name ?? 'Accessories & Phones' }}</span>

                <h1>{{ $product->name }}</h1>

                <p>{{ Str::limit($product->short_description ?? $product->description, 120) }}</p>

            </div>
        </section>

        <!-- Product Detail Section -->
        <section class="section">
            <div class="container">
                <div class="product-detail-grid">

                    <!-- Product Gallery -->
                    <div class="product-gallery">
                        <div class="main-image">
                            @if($product->thumbnail)
                                <img id="main-product-image" src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}">
                            @elseif($product->images && count($product->images) > 0)
                                <img id="main-product-image" src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}">
                            @else
                                <img id="main-product-image" src="{{ asset('assets/workshop.jpg') }}" alt="{{ $product->name }}">
                            @endif
                        </div>
                        @if($product->images && count($product->images) > 1)
                            <div class="thumbnails">
                                @foreach($product->images as $index => $image)
                                    <button class="thumbnail {{ $index === 0 ? 'active' : '' }}" 
                                            onclick="changeMainImage('{{ asset('storage/' . $image) }}', this)"
                                            aria-label="View image {{ $index + 1 }}">
                                        <img src="{{ asset('storage/' . $image) }}" alt="{{ $product->name }} - Image {{ $index + 1 }}">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div class="product-info-detail">
                        @if($product->category)
                            <span class="product-category">{{ $product->category->name }}</span>
                        @endif

                        <h1 class="product-title">{{ $product->name }}</h1>

                        <div class="product-rating">
                            <span class="stars">★★★★★</span>
                            <span class="review-count">(0 reviews)</span>
                        </div>

                        <div class="product-price-detail">
                            @if($product->sale_price && $product->sale_price < $product->price)
                                <span class="sale-price">GH₵ {{ number_format($product->sale_price, 2) }}</span>
                                <span class="original-price">GH₵ {{ number_format($product->price, 2) }}</span>
                                <span class="discount-badge">Save {{ round((1 - $product->sale_price / $product->price) * 100) }}%</span>
                            @else
                                <span class="current-price">GH₵ {{ number_format($product->price, 2) }}</span>
                            @endif
                        </div>

                        <div class="product-short-description">
                            <p>{{ $product->short_description ?? $product->description }}</p>
                        </div>

                        <!-- Stock Status -->
                        <div class="stock-status {{ $product->isInStock() ? 'in-stock' : 'out-of-stock' }}">
                            @if($product->isInStock())
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                                <span>
                                    @if($product->track_inventory && $product->stock_quantity < 10)
                                        Only {{ $product->stock_quantity }} left in stock
                                    @else
                                        In Stock
                                    @endif
                                </span>
                            @else
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="15" y1="9" x2="9" y2="15"/>
                                    <line x1="9" y1="9" x2="15" y2="15"/>
                                </svg>
                                <span>Out of Stock</span>
                            @endif
                        </div>

                        <!-- SKU -->
                        @if($product->sku)
                            <div class="product-sku">
                                <strong>SKU:</strong> {{ $product->sku }}
                            </div>
                        @endif

                        <!-- Quantity Selector -->
                        <div class="quantity-selector">
                            <label for="quantity">Quantity</label>
                            <div class="qty-input">
                                <button type="button" class="qty-btn minus" onclick="changeQty(-1)" aria-label="Decrease quantity">−</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->track_inventory ? $product->stock_quantity : 99 }}" readonly>
                                <button type="button" class="qty-btn plus" onclick="changeQty(1)" aria-label="Increase quantity">+</button>
                            </div>
                        </div>

                        <!-- Add to Cart -->
                        <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form" class="add-to-cart-form-detail">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" id="quantity-input" value="1">
                            
                            <button type="submit" 
                                    class="btn btn-primary btn-lg add-to-cart-main"
                                    {{ !$product->isInStock() ? 'disabled' : '' }}>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="9" cy="21" r="1"/>
                                    <circle cx="20" cy="21" r="1"/>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
                                </svg>
                                {{ $product->isInStock() ? 'Add to Cart' : 'Out of Stock' }}
                            </button>
                        </form>

                        <!-- Wishlist / Compare -->
                        <div class="product-meta-actions">
                            <button class="btn btn-outline btn-icon" aria-label="Add to wishlist">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                                </svg>
                            </button>
                            <button class="btn btn-outline btn-icon" aria-label="Compare">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="3" width="7" height="7"/>
                                    <rect x="15" y="3" width="7" height="7"/>
                                    <rect x="2" y="14" width="7" height="7"/>
                                    <rect x="15" y="14" width="7" height="7"/>
                                </svg>
                            </button>
                            <button class="btn btn-outline btn-icon" aria-label="Share">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="18" cy="5" r="3"/>
                                    <circle cx="6" cy="12" r="3"/>
                                    <circle cx="18" cy="19" r="3"/>
                                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Product Meta -->
                        <div class="product-meta">
                            @if($product->weight)
                                <div class="meta-item">
                                    <strong>Weight:</strong> {{ $product->weight }} kg
                                </div>
                            @endif
                            @if($product->dimensions && count($product->dimensions) > 0)
                                <div class="meta-item">
                                    <strong>Dimensions:</strong> 
                                    @foreach($product->dimensions as $key => $value)
                                        {{ $key }}: {{ $value }}cm
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Product Tabs -->
                <div class="product-tabs" style="margin-top: 60px;">
                    <div class="tab-nav">
                        <button class="tab-btn active" data-tab="description">Description</button>
                        <button class="tab-btn" data-tab="specifications">Specifications</button>
                        <button class="tab-btn" data-tab="reviews">Reviews (0)</button>
                    </div>

                    <div class="tab-panels">
                        <div class="tab-panel active" id="tab-description">
                            <div class="product-description-full">
                                {!! $product->description !!}
                            </div>
                        </div>

                        <div class="tab-panel" id="tab-specifications">
                            @if($product->attributes && count($product->attributes) > 0)
                                <table class="specs-table">
                                    <tbody>
                                        @foreach($product->attributes as $key => $value)
                                            <tr>
                                                <th>{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                                                <td>{{ is_array($value) ? implode(', ', $value) : $value }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="muted">No specifications available.</p>
                            @endif
                        </div>

                        <div class="tab-panel" id="tab-reviews">
                            <p class="muted">No reviews yet. Be the first to review this product.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Products -->
        @if($relatedProducts->isNotEmpty())
        <section class="section section-soft">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">You may also like</span>
                    <h2>Related Products</h2>
                </div>

                <div class="product-grid">
                    @foreach($relatedProducts as $related)
                        <article class="product-card" data-reveal>
                            <div class="product-image">
                                @if($related->thumbnail)
                                    <img src="{{ asset('storage/' . $related->thumbnail) }}" alt="{{ $related->name }}" loading="lazy">
                                @elseif($related->images && count($related->images) > 0)
                                    <img src="{{ asset('storage/' . $related->images[0]) }}" alt="{{ $related->name }}" loading="lazy">
                                @else
                                    <img src="{{ asset('assets/workshop.jpg') }}" alt="{{ $related->name }}" loading="lazy">
                                @endif
                                @if($related->sale_price && $related->sale_price < $related->price)
                                    <span class="badge sale">Sale</span>
                                @endif
                                @if(!$related->isInStock())
                                    <span class="badge out-of-stock">Out of Stock</span>
                                @endif
                            </div>
                            <div class="product-info">
                                @if($related->category)
                                    <span class="product-category">{{ $related->category->name }}</span>
                                @endif
                                <h3 class="product-name">
                                    <a href="{{ route('product.show', $related->slug) }}">{{ $related->name }}</a>
                                </h3>
                                <div class="product-price">
                                    @if($related->sale_price && $related->sale_price < $related->price)
                                        <span class="sale-price">GH₵ {{ number_format($related->sale_price, 2) }}</span>
                                        <span class="original-price">GH₵ {{ number_format($related->price, 2) }}</span>
                                    @else
                                        <span class="current-price">GH₵ {{ number_format($related->price, 2) }}</span>
                                    @endif
                                </div>
                                <div class="product-actions">
                                    <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $related->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" 
                                                class="btn btn-primary add-to-cart-btn"
                                                {{ !$related->isInStock() ? 'disabled' : '' }}>
                                            {{ $related->isInStock() ? 'Add to Cart' : 'Out of Stock' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('product.show', $related->slug) }}" class="btn btn-outline btn-sm">Details</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

    @endSection

@push('scripts')
<script>
    function changeMainImage(src, btn) {
        document.getElementById('main-product-image').src = src;
        document.querySelectorAll('.thumbnail').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    function changeQty(delta) {
        const input = document.getElementById('quantity');
        const hiddenInput = document.getElementById('quantity-input');
        const max = parseInt(input.max) || 99;
        const min = parseInt(input.min) || 1;
        let val = parseInt(input.value) || 1;
        val = Math.max(min, Math.min(max, val + delta));
        input.value = val;
        hiddenInput.value = val;
    }

    // Tab switching
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const tab = this.dataset.tab;
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('tab-' + tab).classList.add('active');
        });
    });

    // Add to cart AJAX for detail page
    document.getElementById('add-to-cart-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const btn = form.querySelector('.add-to-cart-main');
        const originalHTML = btn.innerHTML;
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Adding...';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: form.querySelector('[name="product_id"]').value,
                quantity: parseInt(form.querySelector('[name="quantity"]').value) || 1
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> Added!';
                btn.classList.add('btn-success');
                updateCartCount(data.cart_count);
                
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.classList.remove('btn-success');
                    btn.disabled = false;
                }, 1500);
            }
        })
        .catch(() => {
            btn.innerHTML = originalHTML;
            btn.disabled = false;
        });
    });

    function updateCartCount(count) {
        const badge = document.querySelector('.cart-count');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }
    }

    // Initialize cart count on load
    fetch('{{ route("cart.count") }}')
        .then(r => r.json())
        .then(data => updateCartCount(data.count));
</script>
@endsection