@extends('dashboard.layout')

@section('title', $category->name)
@section('page-title', $category->name)

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Category</span>
            <h2>{{ $category->name }}</h2>
            <p class="muted">{{ $category->description ?? 'No description' }}</p>
        </div>
        <div style="display:flex;gap:12px;">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline" style="color:var(--ink);border-color:var(--line);">Back</a>
        </div>
    </div>

    <div class="dash-grid" style="grid-template-columns: 300px 1fr;">
        <div class="panel">
            <h3 style="margin:0 0 16px;">Details</h3>
            <dl style="font-size:13px;">
                <dt class="muted">Slug</dt>
                <dd style="margin:0 0 12px;font-weight:600;">{{ $category->slug }}</dd>
                
                <dt class="muted">Icon</dt>
                <dd style="margin:0 0 12px;font-size:24px;">{{ $category->icon ?? '—' }}</dd>
                
                <dt class="muted">Parent</dt>
                <dd style="margin:0 0 12px;">{{ $category->parent->name ?? 'Root Category' }}</dd>
                
                <dt class="muted">Sort Order</dt>
                <dd style="margin:0 0 12px;">{{ $category->sort_order }}</dd>
                
                <dt class="muted">Status</dt>
                <dd style="margin:0 0 12px;">
                    <span class="badge badge-{{ $category->is_active ? 'paid' : 'cancelled' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
                
                <dt class="muted">Created</dt>
                <dd style="margin:0 0 12px;">{{ $category->created_at->format('M d, Y H:i') }}</dd>
                
                <dt class="muted">Image</dt>
                <dd style="margin:0;">
                    @if($category->image)
                        <img src="{{ asset($category->image) }}" alt="" style="max-height:150px;border-radius:8px;">
                    @else
                        <span class="muted">No image</span>
                    @endif
                </dd>
            </dl>
        </div>

        <div>
            <div class="panel" style="margin-bottom:16px;">
                <div class="panel-head">
                    <h3>Subcategories ({{ $category->children_count }})</h3>
                </div>
                @if($category->children->isEmpty())
                    <p class="muted" style="text-align:center;padding:20px;">No subcategories</p>
                @else
                    <div style="overflow-x:auto;">
                        <table class="dash-table">
                            <thead>
                                <tr><th>Name</th><th>Products</th><th>Services</th><th>Courses</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @foreach($category->children as $child)
                                    <tr>
                                        <td><strong>{{ $child->name }}</strong></td>
                                        <td>{{ $child->products_count }}</td>
                                        <td>{{ $child->services_count }}</td>
                                        <td>{{ $child->training_courses_count }}</td>
                                        <td><span class="badge badge-{{ $child->is_active ? 'paid' : 'cancelled' }}">{{ $child->is_active ? 'Active' : 'Inactive' }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="panel" style="margin-bottom:16px;">
                <div class="panel-head">
                    <h3>Products ({{ $category->products_count }})</h3>
                </div>
                @if($category->products->isEmpty())
                    <p class="muted" style="text-align:center;padding:20px;">No products</p>
                @else
                    <div style="overflow-x:auto;">
                        <table class="dash-table">
                            <thead>
                                <tr><th>Product</th><th>Price</th><th>Stock</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @foreach($category->products->take(10) as $product)
                                    <tr>
                                        <td><strong>{{ $product->name }}</strong></td>
                                        <td>GH₵ {{ number_format($product->price, 2) }}</td>
                                        <td>{{ $product->track_inventory ? $product->stock_quantity : 'N/A' }}</td>
                                        <td><span class="badge badge-{{ $product->is_active ? 'paid' : 'cancelled' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></td>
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