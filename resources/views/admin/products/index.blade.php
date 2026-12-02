@extends('dashboard.layout')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Catalog</span>
            <h2>Products</h2>
            <p>Manage all products for sale.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="search" name="search" placeholder="Search products..." value="{{ request('search') }}">
            <select name="category_id">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="type">
                <option value="">All Types</option>
                <option value="physical" {{ request('type') === 'physical' ? 'selected' : '' }}>Physical</option>
                <option value="digital" {{ request('type') === 'digital' ? 'selected' : '' }}>Digital</option>
                <option value="service" {{ request('type') === 'service' ? 'selected' : '' }}>Service</option>
                <option value="subscription" {{ request('type') === 'subscription' ? 'selected' : '' }}>Subscription</option>
            </select>
            <select name="is_active">
                <option value="">All Status</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>

        @if($products->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No products found.</p>
        @else
            <div style="overflow-x:auto;">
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    @if($product->thumbnail)
                                        <img src="{{ asset($product->thumbnail) }}" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:6px;margin-right:8px;vertical-align:middle;">
                                    @endif
                                    <strong>{{ $product->name }}</strong>
                                </td>
                                <td class="muted">{{ $product->sku }}</td>
                                <td class="muted">{{ $product->category->name ?? '—' }}</td>
                                <td>
                                    <span class="badge badge-{{ badge_class($product->type) }}" style="font-size:11px;">{{ ucfirst($product->type) }}</span>
                                </td>
                                <td>
                                    GH₵ {{ number_format($product->price, 2) }}
                                    @if($product->sale_price)
                                        <br><small class="muted" style="text-decoration:line-through;">GH₵ {{ number_format($product->sale_price, 2) }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($product->track_inventory)
                                        <span class="{{ $product->isLowStock() ? 'badge badge-pending' : '' }}">{{ $product->stock_quantity }}</span>
                                    @else
                                        <span class="muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $product->is_active ? 'paid' : 'cancelled' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    @if($product->is_featured)
                                        <span class="badge badge-paid" style="font-size:10px;margin-left:4px;">Featured</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline;" onsubmit="return confirm('Delete this product?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline btn-sm" style="color:var(--danger);border-color:var(--danger);">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $products->links() }}
        @endif
    </div>
@endsection