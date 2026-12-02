@extends('dashboard.layout')

@section('title', $product->name)
@section('page-title', $product->name)

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Product</span>
            <h2>{{ $product->name }}</h2>
            <p class="muted">{{ $product->short_description ?? 'No description' }}</p>
        </div>
        <div style="display:flex;gap:12px;">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline" style="color:var(--ink);border-color:var(--line);">Back</a>
        </div>
    </div>

    <div class="dash-grid" style="grid-template-columns: 350px 1fr;">
        <div class="panel">
            <h3 style="margin:0 0 16px;">Images</h3>
            @if($product->thumbnail)
                <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" style="width:100%;height:250px;object-fit:cover;border-radius:12px;margin-bottom:16px;">
            @endif
            @if($product->images && count($product->images))
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(100px,1fr));gap:8px;">
                    @foreach($product->images as $img)
                        <img src="{{ asset($img) }}" alt="" style="width:100%;height:100px;object-fit:cover;border-radius:8px;">
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Details</h3>
                <dl style="font-size:13px;">
                    <dt class="muted">SKU</dt>
                    <dd style="margin:0 0 12px;font-weight:600;">{{ $product->sku }}</dd>
                    
                    <dt class="muted">Slug</dt>
                    <dd style="margin:0 0 12px;">{{ $product->slug }}</dd>
                    
                    <dt class="muted">Category</dt>
                    <dd style="margin:0 0 12px;">{{ $product->category->name ?? '—' }}</dd>
                    
                    <dt class="muted">Type</dt>
                    <dd style="margin:0 0 12px;">
                        <span class="badge badge-{{ badge_class($product->type) }}">{{ ucfirst($product->type) }}</span>
                    </dd>
                    
                    <dt class="muted">Unit</dt>
                    <dd style="margin:0 0 12px;">{{ $product->unit }}</dd>
                    
                    <dt class="muted">Price</dt>
                    <dd style="margin:0 0 12px;font-weight:700;color:var(--orange);font-size:16px;">GH₵ {{ number_format($product->price, 2) }}</dd>
                    
                    @if($product->sale_price)
                        <dt class="muted">Sale Price</dt>
                        <dd style="margin:0 0 12px;text-decoration:line-through;color:var(--muted);">GH₵ {{ number_format($product->sale_price, 2) }}</dd>
                    @endif
                    
                    <dt class="muted">Stock</dt>
                    <dd style="margin:0 0 12px;">
                        @if($product->track_inventory)
                            <span class="{{ $product->isLowStock() ? 'badge badge-pending' : 'badge badge-paid' }}">
                                {{ $product->stock_quantity }} {{ $product->unit }}
                            </span>
                            @if($product->isLowStock())
                                <br><small class="muted">⚠ Low stock!</small>
                            @endif
                        @else
                            <span class="muted">Not tracked</span>
                        @endif
                    </dd>
                    
                    <dt class="muted">Low Stock Threshold</dt>
                    <dd style="margin:0 0 12px;">{{ $product->low_stock_threshold }}</dd>
                    
                    <dt class="muted">Weight</dt>
                    <dd style="margin:0 0 12px;">{{ $product->weight ? $product->weight . ' kg' : '—' }}</dd>
                    
                    <dt class="muted">Dimensions</dt>
                    <dd style="margin:0 0 12px;">
                        @if($product->dimensions)
                            {{ $product->dimensions['length'] ?? '—' }} × {{ $product->dimensions['width'] ?? '—' }} × {{ $product->dimensions['height'] ?? '—' }} cm
                        @else
                            —
                        @endif
                    </dd>
                    
                    <dt class="muted">Attributes</dt>
                    <dd style="margin:0 0 12px;">
                        @if($product->attributes && count($product->attributes))
                            <ul style="margin:0;padding-left:20px;">
                                @foreach($product->attributes as $key => $value)
                                    <li><strong>{{ $key }}:</strong> {{ $value }}</li>
                                @endforeach
                            </ul>
                        @else
                            —
                        @endif
                    </dd>
                    
                    <dt class="muted">Status</dt>
                    <dd style="margin:0 0 12px;">
                        <span class="badge badge-{{ $product->is_active ? 'paid' : 'cancelled' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        @if($product->is_featured)
                            <span class="badge badge-paid" style="font-size:10px;margin-left:4px;">Featured</span>
                        @endif
                    </dd>
                    
                    <dt class="muted">Created</dt>
                    <dd style="margin:0;">{{ $product->created_at->format('M d, Y H:i') }}</dd>
                </dl>
            </div>

            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Recent Orders</h3>
                @if($product->orderItems->isEmpty())
                    <p class="muted" style="text-align:center;padding:20px;">No orders yet</p>
                @else
                    <div style="overflow-x:auto;">
                        <table class="dash-table">
                            <thead>
                                <tr><th>Order</th><th>Customer</th><th>Qty</th><th>Price</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                @foreach($product->orderItems->take(10) as $item)
                                    <tr>
                                        <td><strong>{{ $item->order->order_number }}</strong></td>
                                        <td class="muted">{{ $item->order->customer->name ?? 'N/A' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>GH₵ {{ number_format($item->unit_price, 2) }}</td>
                                        <td class="muted">{{ $item->order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection