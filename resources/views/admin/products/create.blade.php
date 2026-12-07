@extends('dashboard.layout')

@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')

<div class="page-head">
    <div>
        <span class="eyebrow">CATALOG MANAGEMENT</span>
        <h2>Add Product</h2>
        <p>Create a new product and configure its pricing, inventory and details.</p>
    </div>

    <a href="{{ route('admin.products.index') }}" class="btn btn-outline">
        Back to Products
    </a>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="product-form-layout">

        <div class="product-form-main">

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Basic information</h3>
                    <p>Enter the product's name and general description.</p>
                </div>

                <div class="form-grid">
                    <div class="field full-width">
                        <label for="name">Product name <span class="required">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter product name"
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
                            value="{{ old('sku') }}"
                            placeholder="e.g. PROD-001"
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
                            value="{{ old('slug') }}"
                            placeholder="product-url-slug"
                        >
                        @error('slug') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field full-width">
                        <label for="short_description">Short description</label>
                        <textarea
                            id="short_description"
                            name="short_description"
                            rows="2"
                            placeholder="A brief summary of the product"
                        >{{ old('short_description') }}</textarea>
                        @error('short_description') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field full-width">
                        <label for="description">Full description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="6"
                            placeholder="Enter the full product description"
                        >{{ old('description') }}</textarea>
                        @error('description') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Pricing and classification</h3>
                    <p>Set the product type, category and selling prices.</p>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="type">Product type <span class="required">*</span></label>
                        <select name="type" id="type" required>
                            <option value="">Select type</option>
                            <option value="physical" {{ old('type') === 'physical' ? 'selected' : '' }}>Physical</option>
                            <option value="digital" {{ old('type') === 'digital' ? 'selected' : '' }}>Digital</option>
                            <option value="service" {{ old('type') === 'service' ? 'selected' : '' }}>Service</option>
                            <option value="subscription" {{ old('type') === 'subscription' ? 'selected' : '' }}>Subscription</option>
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
                                    {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}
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
                            value="{{ old('price') }}"
                            min="0"
                            step="0.01"
                            placeholder="0.00"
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
                            value="{{ old('sale_price') }}"
                            min="0"
                            step="0.01"
                            placeholder="0.00"
                        >
                        @error('sale_price') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="unit">Unit</label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit', 'piece') }}"
                            placeholder="e.g. piece, pack, hour"
                        >
                        @error('unit') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Inventory</h3>
                    <p>Configure stock quantities and low-stock notifications.</p>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="stock_quantity">Stock quantity</label>
                        <input
                            type="number"
                            id="stock_quantity"
                            name="stock_quantity"
                            value="{{ old('stock_quantity', 0) }}"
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
                            value="{{ old('low_stock_threshold', 5) }}"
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
                        {{ old('track_inventory', true) ? 'checked' : '' }}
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
                    <p>Optional weight and product dimensions.</p>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="weight">Weight</label>
                        <input
                            type="text"
                            id="weight"
                            name="weight"
                            value="{{ old('weight') }}"
                            placeholder="e.g. 2.5 kg"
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
                        >{{ old('dimensions') }}</textarea>
                        <small class="field-help">Enter dimensions as valid JSON using length, width and height keys.</small>
                        @error('dimensions') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Additional attributes</h3>
                    <p>Add custom product specifications in JSON format.</p>
                </div>

                <div class="field">
                    <label for="attributes">Attributes (JSON)</label>
                    <textarea
                        id="attributes"
                        name="attributes"
                        rows="6"
                        placeholder='{"brand": "Example", "colour": "Black"}'
                    >{{ old('attributes') }}</textarea>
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
                        {{ old('is_active', true) ? 'checked' : '' }}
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
                        {{ old('is_featured') ? 'checked' : '' }}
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
                    <p>Upload the main image for this product.</p>
                </div>

                <div class="field">
                    <label for="thumbnail">Thumbnail image</label>
                    <input
                        type="file"
                        id="thumbnail"
                        name="thumbnail"
                        accept="image/*"
                    >
                    @error('thumbnail') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div id="thumbnail-preview" class="upload-preview">
                    <span>Image preview will appear here.</span>
                </div>
            </div>

            <div class="panel form-panel">
                <div class="form-panel-heading">
                    <h3>Product gallery</h3>
                    <p>Upload additional product images.</p>
                </div>

                <div class="field">
                    <label for="images">Additional images</label>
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
        <button type="submit" class="btn btn-primary">Create Product</button>
    </div>

</form>

@endsection

@push('styles')
<style>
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

    .upload-preview {
        min-height: 130px;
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

    .upload-preview img { width: 100%; height: 180px; object-fit: contain; }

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
                thumbnailPreview.innerHTML = '<span>Image preview will appear here.</span>';
                return;
            }

            const image = document.createElement('img');
            image.alt = 'Thumbnail preview';
            image.src = URL.createObjectURL(file);
            thumbnailPreview.appendChild(image);
        });
    }

    if (imagesInput && galleryPreview) {
        imagesInput.addEventListener('change', function () {
            galleryPreview.innerHTML = '';

            Array.from(this.files || []).forEach(function (file) {
                const image = document.createElement('img');
                image.alt = 'Product image preview';
                image.src = URL.createObjectURL(file);
                galleryPreview.appendChild(image);
            });
        });
    }
});
</script>
@endpush