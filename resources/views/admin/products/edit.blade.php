@extends('dashboard.layout')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="form-grid">
                <div class="field full">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ $product->name }}" required>
                </div>

                <div class="field">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" value="{{ $product->slug }}">
                </div>

                <div class="field">
                    <label>SKU</label>
                    <input type="text" name="sku" value="{{ $product->sku }}" required>
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3">{{ $product->description }}</textarea>
                </div>

                <div class="field full">
                    <label>Short Description</label>
                    <textarea name="short_description" rows="2">{{ $product->short_description }}</textarea>
                </div>

                <div class="field">
                    <label>Price (GH₵)</label>
                    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required min="0">
                </div>

                <div class="field">
                    <label>Sale Price (GH₵)</label>
                    <input type="number" step="0.01" name="sale_price" value="{{ $product->sale_price ?? '' }}" min="0">
                </div>

                <div class="field">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Product Type</label>
                    <select name="type" required>
                        <option value="physical" {{ $product->type === 'physical' ? 'selected' : '' }}>Physical</option>
                        <option value="digital" {{ $product->type === 'digital' ? 'selected' : '' }}>Digital</option>
                        <option value="service" {{ $product->type === 'service' ? 'selected' : '' }}>Service</option>
                        <option value="subscription" {{ $product->type === 'subscription' ? 'selected' : '' }}>Subscription</option>
                    </select>
                </div>

                <div class="field">
                    <label>Unit</label>
                    <input type="text" name="unit" value="{{ $product->unit }}">
                </div>

                <div class="field">
                    <label>Stock Quantity</label>
                    <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" min="0">
                </div>

                <div class="field">
                    <label>Low Stock Threshold</label>
                    <input type="number" name="low_stock_threshold" value="{{ $product->low_stock_threshold }}" min="0">
                </div>

                <div class="field full">
                    <label>Attributes (JSON)</label>
                    <textarea name="attributes" rows="3">{{ $product->attributes ? json_encode($product->attributes, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>

                <div class="field full">
                    <label>Current Images</label>
                    @if($product->images && count($product->images))
                        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
                            @foreach($product->images as $img)
                                <div style="position:relative;width:80px;height:80px;">
                                    <img src="{{ asset($img) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:6px;">
                                    <label style="position:absolute;top:-8px;right:-8px;background:var(--danger);color:#fff;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;font-size:10px;cursor:pointer;">
                                        <input type="checkbox" name="remove_images[]" value="{{ $img }}" style="display:none;"> ✕
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="muted">No images</p>
                    @endif
                </div>

                <div class="field full">
                    <label>Add More Images</label>
                    <input type="file" name="images[]" accept="image/*" multiple>
                </div>

                <div class="field full">
                    <label>Current Thumbnail</label>
                    @if($product->thumbnail)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset($product->thumbnail) }}" alt="" style="max-height:100px;border-radius:8px;">
                        </div>
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:var(--danger);">
                            <input type="checkbox" name="remove_thumbnail" value="1"> Remove thumbnail
                        </label>
                    @else
                        <p class="muted">No thumbnail</p>
                    @endif
                </div>

                <div class="field full">
                    <label>New Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>

                <div class="field">
                    <label>Weight (kg)</label>
                    <input type="number" step="0.01" name="weight" value="{{ $product->weight ?? '' }}" min="0">
                </div>

                <div class="field">
                    <label>Dimensions (JSON)</label>
                    <input type="text" name="dimensions" value="{{ $product->dimensions ? json_encode($product->dimensions) : '' }}" placeholder='{"length": 10, "width": 5, "height": 2}'>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="track_inventory" value="1" {{ $product->track_inventory ? 'checked' : '' }}> Track Inventory
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}> Active
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}> Featured
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Product</button>
            </div>
        </form>
    </div>
@endsection