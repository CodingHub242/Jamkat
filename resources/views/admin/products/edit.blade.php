@extends('dashboard.layout')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')

<div class="page-head">
    <div>
        <span class="eyebrow">CATALOG MANAGEMENT</span>
        <h2>Edit Product</h2>
        <p>Update product information, pricing, images and inventory.</p>
    </div>

    <div class="head-actions">
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline">
            Back to Products
        </a>

        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline">
            View Product
        </a>
    </div>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="product-form-layout">

        <div class="product-form-main">

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Basic information</h3>
                    <p>Update the product's name and general description.</p>
                </div>

                <div class="form-grid">
                    <div class="field full-width">
                        <label for="name">Product name <span class="required">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            required
                        >
                        @error('name') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="sku">SKU <span class="required">*</span></label>
                        <input
                            type="text"
                            id="sku"
                            name="sku"
                            value="{{ old('sku', $product->sku) }}"
                            required
                        >
                        @error('sku') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="slug">Slug</label>
                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            value="{{ old('slug', $product->slug) }}"
                        >
                        @error('slug') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field full-width">
                        <label for="short_description">Short description</label>
                        <textarea
                            id="short_description"
                            name="short_description"
                            rows="2"
                        >{{ old('short_description', $product->short_description) }}</textarea>
                        @error('short_description') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field full-width">
                        <label for="description">Full description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="6"
                        >{{ old('description', $product->description) }}</textarea>
                        @error('description') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Pricing and classification</h3>
                    <p>Manage the product type, category and selling prices.</p>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="type">Product type <span class="required">*</span></label>
                        <select name="type" id="type" required>
                            <option value="">Select type</option>
                            <option value="physical" {{ old('type', $product->type) === 'physical' ? 'selected' : '' }}>Physical</option>
                            <option value="digital" {{ old('type', $product->type) === 'digital' ? 'selected' : '' }}>Digital</option>
                            <option value="service" {{ old('type', $product->type) === 'service' ? 'selected' : '' }}>Service</option>
                            <option value="subscription" {{ old('type', $product->type) === 'subscription' ? 'selected' : '' }}>Subscription</option>
                        </select>
                        @error('type') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id">
                            <option value="">Select category</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="price">Regular price <span class="required">*</span></label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            step="0.01"
                            required
                        >
                        @error('price') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="sale_price">Sale price</label>
                        <input
                            type="number"
                            id="sale_price"
                            name="sale_price"
                            value="{{ old('sale_price', $product->sale_price) }}"
                            min="0"
                            step="0.01"
                        >
                        @error('sale_price') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="unit">Unit</label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit', $product->unit) }}"
                        >
                        @error('unit') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Inventory</h3>
                    <p>Update stock quantities and tracking settings.</p>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="stock_quantity">Stock quantity</label>
                        <input
                            type="number"
                            id="stock_quantity"
                            name="stock_quantity"
                            value="{{ old('stock_quantity', $product->stock_quantity) }}"
                            min="0"
                        >
                        @error('stock_quantity') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="low_stock_threshold">Low stock threshold</label>
                        <input
                            type="number"
                            id="low_stock_threshold"
                            name="low_stock_threshold"
                            value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}"
                            min="0"
                        >
                        @error('low_stock_threshold') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>

                <label class="check-option">
                    <input
                        type="checkbox"
                        name="track_inventory"
                        value="1"
                        {{ old('track_inventory', $product->track_inventory) ? 'checked' : '' }}
                    >
                    <span>
                        <strong>Track inventory</strong>
                        <small>Monitor available stock for this product.</small>
                    </span>
                </label>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Physical specifications</h3>
                    <p>Update weight and product dimensions.</p>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="weight">Weight</label>
                        <input
                            type="text"
                            id="weight"
                            name="weight"
                            value="{{ old('weight', $product->weight) }}"
                        >
                        @error('weight') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field full-width">
                        <label for="dimensions">Dimensions (JSON)</label>
                        <textarea
                            id="dimensions"
                            name="dimensions"
                            rows="4"
                            placeholder='{"length": 10, "width": 5, "height": 3}'
                        >{{ old('dimensions', $product->dimensions ? json_encode($product->dimensions, JSON_PRETTY_PRINT) : '') }}</textarea>
                        <small class="field-help">Enter dimensions as valid JSON using length, width and height keys.</small>
                        @error('dimensions') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Additional attributes</h3>
                    <p>Update custom product specifications.</p>
                </div>

                <div class="field">
                    <label for="attributes">Attributes (JSON)</label>
                    <textarea
                        id="attributes"
                        name="attributes"
                        rows="6"
                        placeholder='{"brand": "Example", "colour": "Black"}'
                    >{{ old('attributes', $product->attributes ? json_encode($product->attributes, JSON_PRETTY_PRINT) : '') }}</textarea>
                    <small class="field-help">Enter a valid JSON object containing your additional product attributes.</small>
                    @error('attributes') <small class="field-error">{{ $message }}</small> @enderror
                </div>
            </div>

        </div>

        <div class="product-form-sidebar">

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Product visibility</h3>
                    <p>Control how this product is presented.</p>
                </div>

                <label class="check-option">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                    >
                    <span>
                        <strong>Active product</strong>
                        <small>Make this product available.</small>
                    </span>
                </label>

                <label class="check-option">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                    >
                    <span>
                        <strong>Featured product</strong>
                        <small>Mark this product as featured.</small>
                    </span>
                </label>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Product thumbnail</h3>
                    <p>Manage the main product image.</p>
                </div>

                @if($product->thumbnail)
                    <div class="existing-thumbnail">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($product->thumbnail) }}"
                            alt="{{ $product->name }}"
                            id="current-thumbnail"
                        >
                    </div>

                    <label class="remove-image-option">
                        <input
                            type="checkbox"
                            name="remove_thumbnail"
                            value="1"
                            {{ old('remove_thumbnail') ? 'checked' : '' }}
                        >
                        Remove current thumbnail
                    </label>
                @endif

                <div class="field upload-field">
                    <label for="thumbnail">
                        {{ $product->thumbnail ? 'Replace thumbnail' : 'Upload thumbnail' }}
                    </label>
                    <input
                        type="file"
                        id="thumbnail"
                        name="thumbnail"
                        accept="image/*"
                    >
                    @error('thumbnail') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div id="thumbnail-preview" class="upload-preview">
                    <span>New image preview will appear here.</span>
                </div>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Product gallery</h3>
                    <p>Manage additional product images.</p>
                </div>

                @if($product->images && count($product->images))
                    <div class="existing-gallery">
                        @foreach($product->images as $image)
                            <label class="existing-image-item">
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($image) }}"
                                    alt="{{ $product->name }}"
                                >

                                <span>
                                    <input
                                        type="checkbox"
                                        name="remove_images[]"
                                        value="{{ $image }}"
                                        {{ in_array($image, old('remove_images', [])) ? 'checked' : '' }}
                                    >
                                    Remove
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif

                <div class="field upload-field">
                    <label for="images">Upload additional images</label>
                    <input
                        type="file"
                        id="images"
                        name="images[]"
                        accept="image/*"
                        multiple
                    >
                    @error('images') <small class="field-error">{{ $message }}</small> @enderror
                    @error('images.*') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div id="gallery-preview" class="gallery-preview"></div>
            </div>

        </div>
    </div>

    <div class="form-submit-bar">
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </div>

</form>

@endsection

@push('styles')
<style>
    .head-actions { display: flex; gap: 8px; flex-wrap: wrap; }

    .product-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 20px;
        align-items: start;
    }

    .product-form-main, .product-form-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
        min-width: 0;
    }

    .form-panel { padding: 20px; }

    .form-panel-heading {
        padding-bottom: 16px;
        margin-bottom: 18px;
        border-bottom: 1px solid var(--line);
    }

    .form-panel-heading h3 { margin: 0 0 5px; font-size: 15px; }
    .form-panel-heading p { margin: 0; color: var(--muted); font-size: 12px; }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .field { min-width: 0; margin-bottom: 0; }
    .field.full-width { grid-column: 1 / -1; }

    .field label {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 600;
        color: var(--ink);
    }

    .field input:not([type="checkbox"]):not([type="file"]),
    .field select,
    .field textarea {
        width: 100%;
        min-width: 0;
        border: 1px solid var(--line);
        border-radius: 5px;
        padding: 10px 12px;
        color: var(--ink);
        background: #fff;
        font: inherit;
        font-size: 13px;
    }

    .field textarea { resize: vertical; line-height: 1.6; }

    .field input:focus, .field select:focus, .field textarea:focus {
        outline: none;
        border-color: #52657d;
        box-shadow: 0 0 0 2px rgba(36, 54, 78, .08);
    }

    .required { color: var(--danger); }
    .field-error { display: block; color: var(--danger); margin-top: 5px; font-size: 11px; }
    .field-help { display: block; color: var(--muted); margin-top: 6px; font-size: 11px; }

    .check-option {
        display: flex;
        gap: 11px;
        align-items: flex-start;
        padding: 13px 0;
        border-bottom: 1px solid var(--line);
        cursor: pointer;
    }

    .check-option:last-child { border-bottom: 0; padding-bottom: 0; }
    .check-option input { margin-top: 3px; accent-color: #1c2c42; }
    .check-option strong { display: block; font-size: 13px; font-weight: 600; }
    .check-option small { display: block; color: var(--muted); font-size: 11px; margin-top: 3px; }

    .existing-thumbnail {
        width: 100%;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: 5px;
        background: var(--paper);
        margin-bottom: 12px;
    }

    .existing-thumbnail img { width: 100%; height: 100%; object-fit: contain; }

    .remove-image-option {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #a33d3d;
        font-size: 12px;
        margin-bottom: 16px;
        cursor: pointer;
    }

    .remove-image-option input { accent-color: #a33d3d; }

    .upload-field { margin-top: 12px; }

    .upload-preview {
        min-height: 100px;
        margin-top: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px dashed var(--line);
        border-radius: 5px;
        background: var(--paper);
        color: var(--muted);
        font-size: 12px;
    }

    .upload-preview img { width: 100%; height: 150px; object-fit: contain; }

    .existing-gallery {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }

    .existing-image-item {
        min-width: 0;
        border: 1px solid var(--line);
        border-radius: 5px;
        padding: 6px;
        cursor: pointer;
    }

    .existing-image-item img {
        display: block;
        width: 100%;
        height: 90px;
        object-fit: cover;
        border-radius: 3px;
    }

    .existing-image-item > span {
        display: flex;
        gap: 6px;
        align-items: center;
        margin-top: 7px;
        font-size: 11px;
        color: var(--muted);
    }

    .existing-image-item input { accent-color: #a33d3d; }

    .gallery-preview {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-top: 12px;
    }

    .gallery-preview img {
        width: 100%;
        height: 75px;
        object-fit: cover;
        border: 1px solid var(--line);
        border-radius: 4px;
    }

    .form-submit-bar {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 0 30px;
    }

    @media (max-width: 900px) {
        .product-form-layout { grid-template-columns: 1fr; }
        .product-form-sidebar { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 600px) {
        .form-grid, .product-form-sidebar { grid-template-columns: 1fr; }
        .field.full-width { grid-column: auto; }
        .form-submit-bar { flex-wrap: wrap; }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const thumbnailInput = document.getElementById('thumbnail');
    const thumbnailPreview = document.getElementById('thumbnail-preview');
    const imagesInput = document.getElementById('images');
    const galleryPreview = document.getElementById('gallery-preview');

    if (thumbnailInput && thumbnailPreview) {
        thumbnailInput.addEventListener('change', function () {
            thumbnailPreview.innerHTML = '';

            const file = this.files && this.files[0];

            if (!file) {
                thumbnailPreview.innerHTML = '<span>New image preview will appear here.</span>';
                return;
            }

            const image = document.createElement('img');
            image.alt = 'New thumbnail preview';
            image.src = URL.createObjectURL(file);
            thumbnailPreview.appendChild(image);
        });
    }

    if (imagesInput && galleryPreview) {
        imagesInput.addEventListener('change', function () {
            galleryPreview.innerHTML = '';

            Array.from(this.files || []).forEach(function (file) {
                const image = document.createElement('img');
                image.alt = 'New product image preview';
                image.src = URL.createObjectURL(file);
                galleryPreview.appendChild(image);
            });
        });
    }
});
</script>
@endpush