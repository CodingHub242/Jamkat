@extends('dashboard.layout')

@section('title', $product->name)
@section('page-title', 'Product Details')

@section('content')

<div class="page-head">
    <div>
        <span class="eyebrow">PRODUCT CATALOGUE</span>
        <h2>{{ $product->name }}</h2>
        <p>{{ $product->short_description ?: 'View product information, pricing and inventory details.' }}</p>
    </div>

    <div class="head-actions">
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline">
            Back to Products
        </a>

        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">
            Edit Product
        </a>
    </div>
</div>

<div class="product-detail-grid">

    <div class="panel product-gallery">
        <div class="main-product-image">
            @if($product->thumbnail)
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::url($product->thumbnail) }}"
                    alt="{{ $product->name }}"
                >
            @else
                <div class="image-placeholder">No product image</div>
            @endif
        </div>

        @if($product->images && count($product->images))
            <div class="product-image-list">
                @foreach($product->images as $image)
                    <div class="product-image-thumb">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($image) }}"
                            alt="{{ $product->name }}"
                        >
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="panel product-overview">
        <div class="panel-heading">
            <div>
                <h3>Product overview</h3>
                <p>Core product information</p>
            </div>
        </div>

        <div class="product-description">
            {{ $product->description ?: 'No product description has been provided.' }}
        </div>

        <div class="detail-list">
            <div class="detail-row">
                <span>SKU</span>
                <strong>{{ $product->sku ?: '—' }}</strong>
            </div>

            <div class="detail-row">
                <span>Slug</span>
                <strong>{{ $product->slug ?: '—' }}</strong>
            </div>

            <div class="detail-row">
                <span>Category</span>
                <strong>{{ $product->category->name ?? 'Uncategorised' }}</strong>
            </div>

            <div class="detail-row">
                <span>Product type</span>
                <strong>
                    <span class="badge {{ badge_class($product->type) }}">
                        {{ ucfirst($product->type) }}
                    </span>
                </strong>
            </div>

            <div class="detail-row">
                <span>Unit</span>
                <strong>{{ $product->unit ?: '—' }}</strong>
            </div>

            <div class="detail-row">
                <span>Regular price</span>
                <strong>{{ number_format((float) $product->price, 2) }}</strong>
            </div>

            <div class="detail-row">
                <span>Sale price</span>
                <strong>
                    {{ $product->sale_price ? number_format((float) $product->sale_price, 2) : '—' }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Status</span>
                <strong>
                    @if($product->is_active)
                        <span class="badge badge-paid">Active</span>
                    @else
                        <span class="badge badge-cancelled">Inactive</span>
                    @endif
                </strong>
            </div>

            <div class="detail-row">
                <span>Featured product</span>
                <strong>{{ $product->is_featured ? 'Yes' : 'No' }}</strong>
            </div>
        </div>
    </div>

</div>

<div class="product-detail-grid secondary-detail-grid">

    <div class="panel">
        <div class="panel-heading">
            <div>
                <h3>Inventory information</h3>
                <p>Stock availability and tracking settings</p>
            </div>
        </div>

        <div class="detail-list">
            <div class="detail-row">
                <span>Inventory tracking</span>
                <strong>{{ $product->track_inventory ? 'Enabled' : 'Disabled' }}</strong>
            </div>

            <div class="detail-row">
                <span>Stock quantity</span>
                <strong>
                    {{ $product->track_inventory ? $product->stock_quantity : 'Not tracked' }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Low stock threshold</span>
                <strong>{{ $product->track_inventory ? $product->low_stock_threshold : '—' }}</strong>
            </div>

            @if($product->track_inventory)
                <div class="detail-row">
                    <span>Stock status</span>
                    <strong>
                        @if($product->isLowStock())
                            <span class="badge badge-cancelled">Low stock</span>
                        @else
                            <span class="badge badge-paid">In stock</span>
                        @endif
                    </strong>
                </div>
            @endif
        </div>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <div>
                <h3>Physical attributes</h3>
                <p>Product measurements and specifications</p>
            </div>
        </div>

        <div class="detail-list">
            <div class="detail-row">
                <span>Weight</span>
                <strong>{{ $product->weight ?: '—' }}</strong>
            </div>

            <div class="detail-row">
                <span>Length</span>
                <strong>{{ $product->dimensions['length'] ?? '—' }}</strong>
            </div>

            <div class="detail-row">
                <span>Width</span>
                <strong>{{ $product->dimensions['width'] ?? '—' }}</strong>
            </div>

            <div class="detail-row">
                <span>Height</span>
                <strong>{{ $product->dimensions['height'] ?? '—' }}</strong>
            </div>
        </div>
    </div>

</div>

@if($product->attributes && count($product->attributes))
    <div class="panel attributes-panel">
        <div class="panel-heading">
            <div>
                <h3>Additional attributes</h3>
                <p>Custom product specifications</p>
            </div>
        </div>

        <div class="attributes-grid">
            @foreach($product->attributes as $key => $value)
                <div class="attribute-item">
                    <span>{{ ucfirst(str_replace('_', ' ', $key)) }}</span>
                    <strong>
                        {{ is_array($value) ? json_encode($value) : $value }}
                    </strong>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="panel orders-panel">
    <div class="panel-heading">
        <div>
            <h3>Recent orders</h3>
            <p>Latest orders containing this product</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Order number</th>
                    <th>Customer</th>
                    <th>Quantity</th>
                    <th>Unit price</th>
                    <th>Order date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($product->orderItems->take(10) as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->order->order_number ?? '—' }}</strong>
                        </td>

                        <td>{{ $item->order->customer->name ?? '—' }}</td>

                        <td>{{ $item->quantity }}</td>

                        <td>{{ number_format((float) $item->unit_price, 2) }}</td>

                        <td>
                            {{ $item->order && $item->order->created_at
                                ? $item->order->created_at->format('d M Y')
                                : '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <h3>No orders yet</h3>
                                <p>This product has not appeared in any orders.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="product-metadata">
    <span>Created {{ $product->created_at ? $product->created_at->format('d M Y, H:i') : '—' }}</span>
</div>

@endsection

@push('styles')
<style>
    .head-actions { display: flex; align-items: center; gap: 10px; }

    .product-detail-grid {
        display: grid;
        grid-template-columns: minmax(260px, 0.85fr) minmax(0, 1.5fr);
        gap: 20px;
        margin-bottom: 20px;
        align-items: start;
    }

    .product-gallery { padding: 18px; }

    .main-product-image {
        height: 330px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 6px;
    }

    .main-product-image img { width: 100%; height: 100%; object-fit: contain; }

    .image-placeholder { color: var(--muted); font-size: 13px; }

    .product-image-list {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 14px;
    }

    .product-image-thumb {
        width: 62px;
        height: 62px;
        border: 1px solid var(--line);
        border-radius: 5px;
        overflow: hidden;
    }

    .product-image-thumb img { width: 100%; height: 100%; object-fit: cover; }

    .product-overview { padding: 0 20px 18px; }

    .product-description {
        padding: 12px 0 18px;
        color: var(--muted);
        line-height: 1.7;
        border-bottom: 1px solid var(--line);
    }

    .detail-list { display: flex; flex-direction: column; }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 13px 0;
        border-bottom: 1px solid var(--line);
        font-size: 13px;
    }

    .detail-row:last-child { border-bottom: 0; }
    .detail-row > span { color: var(--muted); }
    .detail-row > strong { text-align: right; font-weight: 600; }

    .secondary-detail-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }

    .secondary-detail-grid .panel { padding: 0 20px 12px; }

    .attributes-panel, .orders-panel { margin-bottom: 20px; }

    .attributes-panel { padding: 0 20px 20px; }

    .attributes-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .attribute-item {
        padding: 13px;
        border: 1px solid var(--line);
        border-radius: 5px;
    }

    .attribute-item span {
        display: block;
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 6px;
    }

    .attribute-item strong { font-size: 13px; overflow-wrap: anywhere; }

    .orders-panel .panel-heading { padding: 18px 20px; }

    .empty-state { padding: 28px; text-align: center; }
    .empty-state p { color: var(--muted); }

    .product-metadata {
        color: var(--muted);
        font-size: 12px;
        text-align: right;
        padding: 4px 0 20px;
    }

    @media (max-width: 800px) {
        .product-detail-grid, .secondary-detail-grid { grid-template-columns: 1fr; }
        .attributes-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 520px) {
        .head-actions { width: 100%; flex-wrap: wrap; }
        .attributes-grid { grid-template-columns: 1fr; }
        .detail-row { align-items: flex-start; }
    }
</style>
@endpush