@extends('dashboard.layout')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')

<div class="page-head">
    <div>
        <span class="eyebrow">CATALOG MANAGEMENT</span>
        <h2>Products</h2>
        <p>Manage your product catalogue, pricing and inventory.</p>
    </div>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <span>+</span> Add Product
    </a>
</div>

<div class="panel product-filter-panel">
    <form action="{{ route('admin.products.index') }}" method="GET">
        <div class="product-filters">

            <div class="field search-field">
                <label for="search">Search products</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by name or SKU..."
                >
            </div>

            <div class="field">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="type">Product type</label>
                <select name="type" id="type">
                    <option value="">All types</option>
                    <option value="physical" {{ request('type') === 'physical' ? 'selected' : '' }}>Physical</option>
                    <option value="digital" {{ request('type') === 'digital' ? 'selected' : '' }}>Digital</option>
                    <option value="service" {{ request('type') === 'service' ? 'selected' : '' }}>Service</option>
                    <option value="subscription" {{ request('type') === 'subscription' ? 'selected' : '' }}>Subscription</option>
                </select>
            </div>

            <div class="field">
                <label for="is_active">Status</label>
                <select name="is_active" id="is_active">
                    <option value="">All statuses</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Apply filters</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Reset</a>
            </div>

        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h3>Product catalogue</h3>
            <p>{{ $products->total() }} products found</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="product-table-info">
                                <div class="product-table-image">
                                    @if($product->thumbnail)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::url($product->thumbnail) }}"
                                            alt="{{ $product->name }}"
                                        >
                                    @else
                                        <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                                    @endif
                                </div>

                                <div>
                                    <strong>{{ $product->name }}</strong>

                                    @if($product->is_featured)
                                        <small class="featured-label">Featured</small>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td>{{ $product->sku ?: '—' }}</td>

                        <td>{{ $product->category->name ?? 'Uncategorised' }}</td>

                        <td>
                            <span class="badge {{ badge_class($product->type) }}">
                                {{ ucfirst($product->type) }}
                            </span>
                        </td>

                        <td>
                            <div class="price-cell">
                                <strong>{{ number_format((float) $product->price, 2) }}</strong>

                                @if($product->sale_price)
                                    <small>Sale: {{ number_format((float) $product->sale_price, 2) }}</small>
                                @endif
                            </div>
                        </td>

                        <td>
                            @if($product->track_inventory)
                                <span class="{{ $product->isLowStock() ? 'stock-low' : 'stock-normal' }}">
                                    {{ $product->stock_quantity }}
                                </span>

                                @if($product->isLowStock())
                                    <small class="stock-warning">Low stock</small>
                                @endif
                            @else
                                <span class="text-muted">Not tracked</span>
                            @endif
                        </td>

                        <td>
                            @if($product->is_active)
                                <span class="badge badge-paid">Active</span>
                            @else
                                <span class="badge badge-cancelled">Inactive</span>
                            @endif
                        </td>

                        <td class="text-right">
                            <div class="table-actions">
                                <a
                                    href="{{ route('admin.products.show', $product) }}"
                                    class="btn btn-sm"
                                >
                                    View
                                </a>

                                <a
                                    href="{{ route('admin.products.edit', $product) }}"
                                    class="btn btn-sm"
                                >
                                    Edit
                                </a>

                                <form style="background:none; border:none; box-shadow:none;"
                                    action="{{ route('admin.products.destroy', $product) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this product?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon">□</div>
                                <h3>No products found</h3>
                                <p>There are no products matching your current filters.</p>
                                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                    Add your first product
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="panel-footer">
            {{ $products->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    .product-filter-panel { padding: 20px; margin-bottom: 22px; }

    .product-filters {
        display: grid;
        grid-template-columns: minmax(200px, 1.5fr) repeat(3, minmax(130px, 1fr)) auto;
        gap: 14px;
        align-items: end;
    }

    .product-filters .field { margin: 0; min-width: 0; }

    .filter-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .product-table-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 190px;
    }

    .product-table-image {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: 6px;
        background: var(--paper);
        color: var(--muted);
        font-weight: 700;
    }

    .product-table-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-table-info strong { display: block; font-weight: 600; }

    .featured-label {
        display: block;
        margin-top: 3px;
        color: var(--orange);
        font-size: 11px;
    }

    .price-cell strong { display: block; }
    .price-cell small, .stock-warning { display: block; margin-top: 3px; color: var(--muted); font-size: 11px; }

    .stock-low { color: var(--danger); font-weight: 700; }
    .stock-normal { color: var(--ink); font-weight: 600; }

    .table-actions {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
        color:darkred;
        white-space: nowrap;
    }

    .table-actions a:hover { background: none;border:none; box-shadow:none; }

    .table-actions form { margin: 0; }

    .btn-danger-outline {
        border: 1px solid #e5bcbc;
        background: transparent;
        color: #a33d3d;
    }

    .btn-danger-outline:hover { background: #fff4f4; }

    .empty-state { padding: 48px 20px; text-align: center; }
    .empty-state-icon { font-size: 32px; color: var(--muted); }
    .empty-state h3 { margin: 12px 0 6px; }
    .empty-state p { color: var(--muted); margin-bottom: 18px; }

    .panel-footer { padding: 18px 20px; border-top: 1px solid var(--line); }

    @media (max-width: 1100px) {
        .product-filters { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .filter-actions { grid-column: 1 / -1; }
    }

    @media (max-width: 600px) {
        .product-filters { grid-template-columns: 1fr; }
        .filter-actions { grid-column: auto; }
        .table-actions { justify-content: flex-start; }
    }
</style>
@endpush