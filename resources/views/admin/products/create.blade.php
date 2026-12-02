@extends('dashboard.layout')

@section('title', 'Create Product')
@section('page-title', 'New Product')

@section('content')
    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-grid">
                <div class="field full">
                    <label>Name</label>
                    <input type="text" name="name" required placeholder="e.g., USB-C Fast Charger">
                </div>

                <div class="field">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" placeholder="auto-generated from name">
                </div>

                <div class="field">
                    <label>SKU</label>
                    <input type="text" name="sku" required placeholder="e.g., ACC-001">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Full description..."></textarea>
                </div>

                <div class="field full">
                    <label>Short Description</label>
                    <textarea name="short_description" rows="2" placeholder="Brief summary for listings..."></textarea>
                </div>

                <div class="field">
                    <label>Price (GH₵)</label>
                    <input type="number" step="0.01" name="price" required min="0" placeholder="0.00">
                </div>

                <div class="field">
                    <label>Sale Price (GH₵)</label>
                    <input type="number" step="0.01" name="sale_price" min="0" placeholder="Optional">
                </div>

                <div class="field">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Product Type</label>
                    <select name="type" required>
                        <option value="physical">Physical</option>
                        <option value="digital">Digital</option>
                        <option value="service">Service</option>
                        <option value="subscription">Subscription</option>
                    </select>
                </div>

                <div class="field">
                    <label>Unit</label>
                    <input type="text" name="unit" value="piece" placeholder="e.g., piece, box, hour">
                </div>

                <div class="field">
                    <label>Stock Quantity</label>
                    <input type="number" name="stock_quantity" value="0" min="0">
                </div>

                <div class="field">
                    <label>Low Stock Threshold</label>
                    <input type="number" name="low_stock_threshold" value="5" min="0">
                </div>

                <div class="field full">
                    <label>Attributes (JSON)</label>
                    <textarea name="attributes" rows="3" placeholder='{"color": "Black", "storage": "128GB"}'></textarea>
                </div>

                <div class="field full">
                    <label>Images</label>
                    <input type="file" name="images[]" accept="image/*" multiple>
                </div>

                <div class="field full">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>

                <div class="field">
                    <label>Weight (kg)</label>
                    <input type="number" step="0.01" name="weight" min="0" placeholder="Optional">
                </div>

                <div class="field">
                    <label>Dimensions (JSON)</label>
                    <input type="text" name="dimensions" placeholder='{"length": 10, "width": 5, "height": 2}'>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="track_inventory" value="1" checked> Track Inventory
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_active" value="1" checked> Active
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_featured" value="1"> Featured
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Product</button>
            </div>
        </form>
    </div>
@endsection