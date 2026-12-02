@extends('dashboard.layout')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')

    <div class="page-head">
        <div>
            <span class="eyebrow">Shop</span>
            <h2>Products</h2>
            <p>Add any type of product and file it under a category.</p>
        </div>
        <button class="btn btn-primary btn-sm" data-modal-open="productModal">
            + Add product
        </button>
    </div>

    <div class="panel">
        <div class="toolbar">
            <input type="search" placeholder="Search products…">
            <select>
                <option>All categories</option>
                <option>Phone accessories</option>
                <option>Pre-owned phones</option>
                <option>Laptops & spares</option>
                <option>Repair tools</option>
            </select>
            <select>
                <option>All types</option>
                <option>Physical</option>
                <option>Digital</option>
                <option>Service</option>
                <option>Subscription</option>
            </select>
        </div>

        <div style="overflow-x:auto;">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['USB-C Fast Charger', 'Phone accessories', 'Physical', 'GH₵ 89.00', '140', 'paid'],
                        ['iPhone 11 (Pre-owned)', 'Pre-owned phones', 'Physical', 'GH₵ 1,650.00', '8', 'paid'],
                        ['Screen Repair Service', 'Repairs', 'Service', 'GH₵ 120.00', '—', 'pending'],
                        ['Office Wi-Fi Setup', 'Software & licenses', 'Service', 'GH₵ 250.00', '—', 'paid'],
                        ['Monthly Device Care', 'Subscription', 'Subscription', 'GH₵ 45.00', '—', 'cancelled'],
                    ] as $p)
                        <tr>
                            <td><strong>{{ $p[0] }}</strong></td>
                            <td class="muted">{{ $p[1] }}</td>
                            <td>{{ $p[2] }}</td>
                            <td>{{ $p[3] }}</td>
                            <td class="muted">{{ $p[4] }}</td>
                            <td>
                                <span class="badge badge-{{ $p[5] }}">{{ ucfirst($p[5]) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('modals')
<div class="dash-modal" id="productModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Add product</h3>
            <button class="modal-close" data-modal-close aria-label="Close">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); this.closest('.dash-modal').classList.remove('open');">
            <div class="modal-body">
                <div class="form-grid">

                    <div class="field full">
                        <label>Product name</label>
                        <input type="text" placeholder="e.g. USB-C Fast Charger" required>
                    </div>

                    <div class="field">
                        <label>Category</label>
                        <select required>
                            <option>Phone accessories</option>
                            <option>Pre-owned phones</option>
                            <option>Laptops & spares</option>
                            <option>Repair tools</option>
                            <option>DStv & satellite</option>
                            <option>Software & licenses</option>
                            <option>+ Create new category</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Product type</label>
                        <select id="productType">
                            <option>Physical</option>
                            <option>Digital</option>
                            <option>Service</option>
                            <option>Subscription</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>SKU / Code</label>
                        <input type="text" placeholder="e.g. ACC-001">
                    </div>

                    <div class="field">
                        <label>Price (GH₵)</label>
                        <input type="number" step="0.01" placeholder="0.00" required>
                    </div>

                    <div class="field">
                        <label>Unit</label>
                        <select>
                            <option>piece</option>
                            <option>box</option>
                            <option>hour</option>
                            <option>month</option>
                            <option>license</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Stock / quantity</label>
                        <input type="number" placeholder="0">
                    </div>

                    <div class="field full">
                        <label>Description</label>
                        <textarea rows="2" placeholder="Short description…"></textarea>
                    </div>

                    {{-- Flexible custom attributes: works for any product type --}}
                    <div class="field full">
                        <label>Custom attributes <span class="muted" style="font-weight:600;">(optional — add anything)</span></label>
                        <div id="attrRows" style="display:grid;gap:10px;"></div>
                        <button type="button" class="btn btn-outline btn-sm"
                                style="color:var(--ink);border-color:var(--line);margin-top:10px;"
                                id="addAttrBtn">+ Add attribute</button>
                    </div>

                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save product</button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    (function () {
        const rows = document.getElementById('attrRows');
        const addBtn = document.getElementById('addAttrBtn');
        if (!rows || !addBtn) return;

        function addRow() {
            const row = document.createElement('div');
            row.style.cssText = 'display:grid;grid-template-columns:1fr 1fr auto;gap:10px;';
            row.innerHTML =
                '<input type="text" placeholder="Attribute (e.g. Colour)">' +
                '<input type="text" placeholder="Value (e.g. Black)">' +
                '<button type="button" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">&times;</button>';
            row.querySelector('button').addEventListener('click', function () { row.remove(); });
            rows.appendChild(row);
        }

        addBtn.addEventListener('click', addRow);
        addRow();
    })();
</script>
@endpush