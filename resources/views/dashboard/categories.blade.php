@extends('dashboard.layout')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')

    <div class="page-head">
        <div>
            <span class="eyebrow">Shop</span>
            <h2>Categories</h2>
            <p>Group the items you sell so products stay organised.</p>
        </div>
        <button class="btn btn-primary btn-sm" data-modal-open="categoryModal">
            + Add category
        </button>
    </div>

    <div class="cat-grid">
        @foreach([
            ['⌁', 'Phone accessories', '128 products'],
            ['▤', 'Pre-owned phones', '34 products'],
            ['▣', 'Laptops & spares', '56 products'],
            ['⚒', 'Repair tools', '89 products'],
            ['◉', 'DStv & satellite', '21 products'],
            ['⌖', 'Software & licenses', '17 products'],
            ['⚙', 'Batteries & power', '43 products'],
            ['▤', 'Screen protectors', '62 products'],
        ] as $cat)
            <article class="card cat-card" data-tilt>
                <div class="card-icon">{{ $cat[0] }}</div>
                <h3 style="font-size:16px;margin-bottom:6px;">{{ $cat[1] }}</h3>
                <span class="cat-count">{{ $cat[2] }}</span>
            </article>
        @endforeach
    </div>

@endsection

@push('modals')
<div class="dash-modal" id="categoryModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Add category</h3>
            <button class="modal-close" data-modal-close aria-label="Close">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); this.closest('.dash-modal').classList.remove('open');">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field full">
                        <label>Category name</label>
                        <input type="text" placeholder="e.g. Phone accessories" required>
                    </div>
                    <div class="field">
                        <label>Icon (emoji / symbol)</label>
                        <input type="text" placeholder="e.g. ⌁" maxlength="4">
                    </div>
                    <div class="field">
                        <label>Parent category</label>
                        <select>
                            <option>None</option>
                            <option>Accessories</option>
                            <option>Devices</option>
                        </select>
                    </div>
                    <div class="field full">
                        <label>Description</label>
                        <textarea rows="2" placeholder="Optional"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save category</button>
            </div>
        </form>
    </div>
</div>
@endpush