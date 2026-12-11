@extends('layouts.layout')

@section('title', 'Shop | Jamkat Technology Home')

@section('description', 'Phone and laptop repairs, accessories, DStv and CCTV installation, and practical repair training in Ghana.')

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / Shop
                </div>

                <span class="eyebrow">Accessories & pre-owned phones</span>

                <h1>Useful tech. Sensible choices.</h1>

                <p>
                    Browse accessories and ask about available pre-owned phones.
                </p>

            </div>
        </section>

        <!-- Shop Section -->
        <section class="section">
            <div class="container">
                <div class="shop-layout">

                    <!-- Sidebar: Categories & Filters -->
                    <aside class="shop-sidebar">
                        <div class="sidebar-section">
                            <h3>Categories</h3>
                            <ul class="category-list">
                                <li>
                                    <a href="{{ route('shop') }}" class="{{ !request('category') ? 'active' : '' }}">
                                        All Products
                                    </a>
                                </li>
                                @foreach($categories as $category)
                                    <li>
                                        <a href="{{ route('shop', ['category' => $category->slug]) }}" 
                                           class="{{ request('category') === $category->slug ? 'active' : '' }}">
                                            {{ $category->name }}
                                            <span class="count">{{ $category->products()->active()->where('type', 'physical')->count() }}</span>
                                        </a>
                                        @if($category->children->isNotEmpty())
                                            <ul class="subcategory-list">
                                                @foreach($category->children as $child)
                                                    <li>
                                                        <a href="{{ route('shop', ['category' => $child->slug]) }}"
                                                           class="{{ request('category') === $child->slug ? 'active' : '' }}">
                                                            {{ $child->name }}
                                                            <span class="count">{{ $child->products()->active()->where('type', 'physical')->count() }}</span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="sidebar-section">
                            <h3>Sort By</h3>
                            <div class="filter-group">
                                <select id="sort-select" class="form-select" onchange="updateSort(this.value)">
                                    <option value="" {{ !request('sort') ? 'selected' : '' }}>Default</option>
                                    <option value="featured" {{ request('sort') === 'featured' ? 'selected' : '' }}>Featured First</option>
                                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                </select>
                            </div>
                        </div>

                        <div class="sidebar-section">
                            <h3>Availability</h3>
                            <div class="filter-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" id="in-stock-filter" {{ request('in_stock') ? 'checked' : '' }} onchange="updateFilters()">
                                    <span class="checkmark"></span>
                                    In Stock Only
                                </label>
                            </div>
                        </div>
                    </aside>

                    <!-- Main: Product Grid -->
                    <main class="shop-main">
                        <div class="shop-header">
                            <div class="results-info">
                                <p>{{ $products->total() }} product{{ $products->total() !== 1 ? 's' : '' }} found</p>
                            </div>
                            <div class="view-toggle">
                                <button class="view-btn active" data-view="grid" aria-label="Grid view">▦</button>
                                <button class="view-btn" data-view="list" aria-label="List view">☰</button>
                            </div>
                        </div>

                        @if($products->isEmpty())
                            <div class="empty-state" data-reveal>
                                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <h3>No products found</h3>
                                <p>Try adjusting your filters or browse all categories.</p>
                                <a href="{{ route('shop') }}" class="btn btn-primary">Clear Filters</a>
                            </div>
                        @else
                            <div class="product-grid" id="product-grid">
                                @foreach($products as $product)
                                    <article class="product-card">
                                        <div class="product-image">
                                            @if($product->thumbnail)
                                                <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" loading="lazy">
                                            @elseif($product->images && count($product->images) > 0)
                                                <img src="{{ asset($product->images[0]) }}" alt="{{ $product->name }}" loading="lazy">
                                            @else
                                                <img src="{{ asset('assets/workshop.jpg') }}" alt="{{ $product->name }}" loading="lazy">
                                            @endif
                                            @if($product->sale_price && $product->sale_price < $product->price)
                                                <span class="badge sale">Sale</span>
                                            @endif
                                            @if(!$product->isInStock())
                                                <span class="badge out-of-stock">Out of Stock</span>
                                            @endif
                                        </div>
                                        <div class="product-info">
                                            @if($product->category)
                                                <span class="product-category">{{ $product->category->name }}</span>
                                            @endif
                                            <h3 class="product-name">
                                                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                                            </h3>
                                            <div class="product-price">
                                                @if($product->sale_price && $product->sale_price < $product->price)
                                                    <span class="sale-price">GH₵ {{ number_format($product->sale_price, 2) }}</span>
                                                    <span class="original-price">GH₵ {{ number_format($product->price, 2) }}</span>
                                                @else
                                                    <span class="current-price">GH₵ {{ number_format($product->price, 2) }}</span>
                                                @endif
                                            </div>
                                            <p class="product-description">{{ Str::limit($product->short_description ?? $product->description, 100) }}</p>
                                            <div class="product-actions">
                                                <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form" style="box-shadow:none;background:transparent;border:none;padding:0;">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button style="border-radius: 0px;margin-left: -15px;width: 200px;" type="submit" 
                                                            class="btn btn-primary add-to-cart-btn"
                                                            {{ !$product->isInStock() ? 'disabled' : '' }}
                                                            data-product-name="{{ $product->name }}">
                                                        {{ $product->isInStock() ? 'Add to Cart' : 'Out of Stock' }}
                                                    </button>
                                                </form>
                                                <a href="{{ route('product.show', $product->slug) }}" class="btn btn-outline btn-sm">Details</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="pagination-wrapper">
                                {{ $products->links() }}
                            </div>
                        @endif
                    </main>
                </div>
            </div>
        </section>

        <!-- Help Choosing Section -->
        <section class="section section-soft">
            <div class="container split">

                <div>

                    <span class="eyebrow">Need help choosing?</span>

                    <h2>Find an option that fits your needs.</h2>

                    <p class="intro">
                        Tell us your budget, preferred brand and what you need
                        the device for. We'll help you check available options.
                    </p>

                    <a class="btn btn-dark" href="{{ route('contact') }}">
                        Talk to Jamkat →
                    </a>

                </div>

                <img
                    src="{{ asset('assets/workshop-training.jpg') }}"
                    alt="Jamkat shop and repair workspace"
                >

            </div>
        </section>

    @endSection

@push('scripts')
<script>
    function updateSort(value) {
        const url = new URL(window.location);
        if (value) {
            url.searchParams.set('sort', value);
        } else {
            url.searchParams.delete('sort');
        }
        window.location.href = url.toString();
    }

    function updateFilters() {
        const url = new URL(window.location);
        const inStock = document.getElementById('in-stock-filter').checked;
        if (inStock) {
            url.searchParams.set('in_stock', '1');
        } else {
            url.searchParams.delete('in_stock');
        }
        window.location.href = url.toString();
    }

    // View toggle
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const grid = document.getElementById('product-grid');
            grid.classList.toggle('list-view', this.dataset.view === 'list');
        });
    });

    // Add to cart AJAX
    document.addEventListener('submit', function(e) {
        if (e.target.matches('.add-to-cart-form')) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('.add-to-cart-btn');
            const originalText = btn.textContent;
            
            btn.disabled = true;
            btn.textContent = 'Adding...';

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
                    btn.textContent = 'Added!';
                    btn.classList.add('btn-success');
                    updateCartCount(data.cart_count);
                    
                    setTimeout(() => {
                        btn.textContent = originalText;
                        btn.classList.remove('btn-success');
                        btn.disabled = false;
                    }, 1500);
                }
            })
            .catch(() => {
                btn.textContent = originalText;
                btn.disabled = false;
            });
        }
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
@endpush
