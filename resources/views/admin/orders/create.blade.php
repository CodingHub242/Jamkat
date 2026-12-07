@extends('dashboard.layout')

@section('title', 'Create Order')
@section('page-title', 'New Order')

@section('content')
    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.orders.store') }}">
            @csrf
            
            <div class="form-grid">
                <div class="field full">
                    <label>Customer</label>
                    <select name="customer_id" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="field">
                    <label>Payment Status</label>
                    <select name="payment_status" required>
                        <option value="pending">Pending</option>
                        <option value="partial">Partial</option>
                        <option value="paid">Paid</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>

                <div class="field">
                    <label>Subtotal (GH₵)</label>
                    <input type="number" step="0.01" name="subtotal" required min="0" id="subtotalInput">
                </div>

                <div class="field">
                    <label>Tax (GH₵)</label>
                    <input type="number" step="0.01" name="tax" value="0" min="0" id="taxInput">
                </div>

                <div class="field">
                    <label>Shipping (GH₵)</label>
                    <input type="number" step="0.01" name="shipping" value="0" min="0" id="shippingInput">
                </div>

                <div class="field">
                    <label>Discount (GH₵)</label>
                    <input type="number" step="0.01" name="discount" value="0" min="0" id="discountInput">
                </div>

                <div class="field">
                    <label>Total (GH₵)</label>
                    <input type="number" step="0.01" name="total" required min="0" id="totalInput" readonly style="background:var(--paper);font-weight:700;">
                </div>

                <div class="field">
                    <label>Currency</label>
                    <input type="text" name="currency" value="GHS" maxlength="3">
                </div>

                <div class="field full">
                    <label>Billing Address (JSON)</label>
                    <textarea name="billing_address" rows="3" placeholder='{"name": "John Doe", "address": "123 Main St", "city": "Accra", "region": "Greater Accra", "phone": "+233 24 000 0000"}'></textarea>
                </div>

                <div class="field full">
                    <label>Shipping Address (JSON)</label>
                    <textarea name="shipping_address" rows="3" placeholder='{"name": "John Doe", "address": "123 Main St", "city": "Accra", "region": "Greater Accra", "phone": "+233 24 000 0000"}'></textarea>
                </div>

                <div class="field full">
                    <label>Notes</label>
                    <textarea name="notes" rows="2" placeholder="Internal notes..."></textarea>
                </div>

                <div class="field full">
                    <label>Order Items</label>
                    <div id="orderItemsContainer">
                        <div class="order-item-row" style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;gap:8px;align-items:end;margin-bottom:8px;padding:12px;background:var(--paper);border-radius:8px;">
                            <div class="field" style="margin:0;">
                                <label>Item (Product/Service)</label>
                                <select name="items[0][type]" class="item-type" required style="width:100%;">
                                    <option value="">Select Type</option>
                                    <option value="product">Product</option>
                                    <option value="service">Service</option>
                                </select>
                            </div>
                            <div class="field" style="margin:0;">
                                <label>Product/Service</label>
                                <select name="items[0][id]" class="item-select" required style="width:100%;" disabled>
                                    <option value="">Select item type first</option>
                                </select>
                            </div>
                            <div class="field" style="margin:0;">
                                <label>Qty</label>
                                <input type="number" name="items[0][quantity]" value="1" min="1" style="width:100%;">
                            </div>
                            <div class="field" style="margin:0;">
                                <label>Unit Price</label>
                                <input type="number" step="0.01" name="items[0][unit_price]" required min="0" style="width:100%;">
                            </div>
                            <div class="field" style="margin:0;">
                                <label>Attributes (JSON)</label>
                                <input type="text" name="items[0][selected_attributes]" placeholder='{"color": "Black"}' style="width:100%;">
                            </div>
                            <button type="button" class="btn btn-outline btn-sm remove-item" style="color:var(--danger);border-color:var(--danger);height:38px;">✕</button>
                        </div>
                    </div>
                    <button type="button" id="addItemBtn" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">+ Add Item</button>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Order</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
//document.addEventListener('DOMContentLoaded', function() {
        const products = @json($products->map(fn($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'price' => $p->price
        ])->values());

        const services = @json($services->map(fn($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'price' => $s->price
        ])->values());

    function populateItemSelect(select, type) {
        select.innerHTML = '<option value="">Select ' + type + '</option>';
        const data = type === 'product' ? products : services;
        data.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.name + ' (GH₵ ' + item.price + ')';
            opt.dataset.price = item.price;
            select.appendChild(opt);
        });
        select.disabled = false;
    }

    function updateTotals() {
        let subtotal = 0;
        document.querySelectorAll('.order-item-row').forEach(row => {
            const qty = parseInt(row.querySelector('[name$="[quantity]"]').value) || 0;
            const price = parseFloat(row.querySelector('[name$="[unit_price]"]').value) || 0;
            subtotal += qty * price;
        });
        
        const tax = parseFloat(document.getElementById('taxInput').value) || 0;
        const shipping = parseFloat(document.getElementById('shippingInput').value) || 0;
        const discount = parseFloat(document.getElementById('discountInput').value) || 0;
        const total = subtotal + tax + shipping - discount;
        
        document.getElementById('subtotalInput').value = subtotal.toFixed(2);
        document.getElementById('totalInput').value = total.toFixed(2);
    }

    document.getElementById('addItemBtn').addEventListener('click', function() {
        const container = document.getElementById('orderItemsContainer');
        const index = container.children.length;
        const row = document.createElement('div');
        row.className = 'order-item-row';
        row.style.cssText = 'display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;gap:8px;align-items:end;margin-bottom:8px;padding:12px;background:var(--paper);border-radius:8px;';
        row.innerHTML = `
            <div class="field" style="margin:0;">
                <label>Item (Product/Service)</label>
                <select name="items[${index}][type]" class="item-type" required style="width:100%;">
                    <option value="">Select Type</option>
                    <option value="product">Product</option>
                    <option value="service">Service</option>
                </select>
            </div>
            <div class="field" style="margin:0;">
                <label>Product/Service</label>
                <select name="items[${index}][id]" class="item-select" required style="width:100%;" disabled>
                    <option value="">Select item type first</option>
                </select>
            </div>
            <div class="field" style="margin:0;">
                <label>Qty</label>
                <input type="number" name="items[${index}][quantity]" value="1" min="1" style="width:100%;">
            </div>
            <div class="field" style="margin:0;">
                <label>Unit Price</label>
                <input type="number" step="0.01" name="items[${index}][unit_price]" required min="0" style="width:100%;">
            </div>
            <div class="field" style="margin:0;">
                <label>Attributes (JSON)</label>
                <input type="text" name="items[${index}][selected_attributes]" placeholder='{"color": "Black"}' style="width:100%;">
            </div>
            <button type="button" class="btn btn-outline btn-sm remove-item" style="color:var(--danger);border-color:var(--danger);height:38px;">✕</button>
        `;
        container.appendChild(row);
        
        // Bind events for new row
        row.querySelector('.item-type').addEventListener('change', function() {
            const select = row.querySelector('.item-select');
            if (this.value) {
                populateItemSelect(select, this.value);
            } else {
                select.innerHTML = '<option value="">Select item type first</option>';
                select.disabled = true;
            }
        });
        
        row.querySelector('.item-select').addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt.dataset.price) {
                row.querySelector('[name$="[unit_price]"]').value = opt.dataset.price;
            }
            updateTotals();
        });
        
        row.querySelector('[name$="[quantity]"], [name$="[unit_price]"]').forEach(input => {
            input.addEventListener('input', updateTotals);
        });
        
        row.querySelector('.remove-item').addEventListener('click', function() {
            if (container.children.length > 1) {
                row.remove();
                updateTotals();
            }
        });
    });

    // Bind events for existing row
    document.querySelectorAll('.order-item-row').forEach(row => {
        row.querySelector('.item-type').addEventListener('change', function() {
            const select = row.querySelector('.item-select');
            if (this.value) {
                populateItemSelect(select, this.value);
            } else {
                select.innerHTML = '<option value="">Select item type first</option>';
                select.disabled = true;
            }
        });
        
        row.querySelector('.item-select').addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt.dataset.price) {
                row.querySelector('[name$="[unit_price]"]').value = opt.dataset.price;
            }
            updateTotals();
        });
        
        row.querySelector('[name$="[quantity]"], [name$="[unit_price]"]').forEach(input => {
            input.addEventListener('input', updateTotals);
        });
        
        row.querySelector('.remove-item').addEventListener('click', function() {
            const container = document.getElementById('orderItemsContainer');
            if (container.children.length > 1) {
                row.remove();
                updateTotals();
            }
        });
    });

    // Tax, shipping, discount inputs
    ['taxInput', 'shippingInput', 'discountInput'].forEach(id => {
        document.getElementById(id).addEventListener('input', updateTotals);
    });

    updateTotals();
//});
</script>
@endpush