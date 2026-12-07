@extends('dashboard.layout')

@section('title', 'Create Order')
@section('page-title', 'New Order')

@section('content')
    <div class="panel order-create-panel">
        <form method="POST" action="{{ route('admin.orders.store') }}" id="createOrderForm">
            @csrf

            <div class="form-grid">
                <div class="field full">
                    <label for="customer_id">Customer</label>
                    <select name="customer_id" id="customer_id" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="status">Order Status</label>
                    <select name="status" id="status" required>
                        @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'pending') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="payment_status">Payment Status</label>
                    <select name="payment_status" id="payment_status" required>
                        @foreach(['pending', 'partial', 'paid', 'failed'] as $status)
                            <option value="{{ $status }}" @selected(old('payment_status', 'pending') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="subtotalInput">Subtotal (GH₵)</label>
                    <input type="number" step="0.01" name="subtotal" id="subtotalInput"
                           value="{{ old('subtotal', '0.00') }}" required min="0" readonly>
                </div>

                <div class="field">
                    <label for="taxInput">Tax (GH₵)</label>
                    <input type="number" step="0.01" name="tax" id="taxInput"
                           value="{{ old('tax', '0') }}" min="0">
                </div>

                <div class="field">
                    <label for="shippingInput">Shipping (GH₵)</label>
                    <input type="number" step="0.01" name="shipping" id="shippingInput"
                           value="{{ old('shipping', '0') }}" min="0">
                </div>

                <div class="field">
                    <label for="discountInput">Discount (GH₵)</label>
                    <input type="number" step="0.01" name="discount" id="discountInput"
                           value="{{ old('discount', '0') }}" min="0">
                </div>

                <div class="field">
                    <label for="totalInput">Total (GH₵)</label>
                    <input type="number" step="0.01" name="total" id="totalInput"
                           value="{{ old('total', '0.00') }}" required min="0" readonly>
                </div>

                <div class="field">
                    <label for="currency">Currency</label>
                    <input type="text" name="currency" id="currency"
                           value="{{ old('currency', 'GHS') }}" maxlength="3">
                </div>

                <div class="field full">
                    <label for="billing_address">Billing Address (JSON)</label>
                    <textarea name="billing_address" id="billing_address" rows="3"
                              placeholder='{"name": "John Doe", "address": "123 Main St", "city": "Accra", "region": "Greater Accra", "phone": "+233 24 000 0000"}'>{{ old('billing_address') }}</textarea>
                </div>

                <div class="field full">
                    <label for="shipping_address">Shipping Address (JSON)</label>
                    <textarea name="shipping_address" id="shipping_address" rows="3"
                              placeholder='{"name": "John Doe", "address": "123 Main St", "city": "Accra", "region": "Greater Accra", "phone": "+233 24 000 0000"}'>{{ old('shipping_address') }}</textarea>
                </div>

                <div class="field full">
                    <label for="notes">Notes</label>
                    <textarea name="notes" id="notes" rows="2"
                              placeholder="Internal notes...">{{ old('notes') }}</textarea>
                </div>

                <div class="field full">
                    <div class="order-items-heading">
                        <div>
                            <label>Order Items</label>
                            <p>Add the products or services included in this order.</p>
                        </div>
                        <button type="button" id="addItemBtn" class="btn btn-outline btn-sm">
                            + Add Item
                        </button>
                    </div>

                    <div id="orderItemsContainer">
                        <div class="order-item-row">
                            <div class="field">
                                <label>Type</label>
                                <select name="items[0][type]" class="item-type" required>
                                    <option value="">Select Type</option>
                                    <option value="product">Product</option>
                                    <option value="service">Service</option>
                                </select>
                            </div>

                            <div class="field">
                                <label>Product / Service</label>
                                <select name="items[0][id]" class="item-select" required disabled>
                                    <option value="">Select item type first</option>
                                </select>
                            </div>

                            <div class="field">
                                <label>Quantity</label>
                                <input type="number" name="items[0][quantity]" value="1" min="1" required>
                            </div>

                            <div class="field">
                                <label>Unit Price (GH₵)</label>
                                <input type="number" step="0.01" name="items[0][unit_price]"
                                       min="0" required>
                            </div>

                            <div class="field">
                                <label>Attributes (JSON)</label>
                                <input type="text" name="items[0][selected_attributes]"
                                       placeholder='{"color": "Black"}'>
                            </div>

                            <button type="button" class="btn btn-outline btn-sm remove-item"
                                    aria-label="Remove item" title="Remove item">
                                ✕
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Order</button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
<style>
    .order-create-panel {
        max-width: 1000px;
    }

    .order-create-panel input,
    .order-create-panel select,
    .order-create-panel textarea {
        width: 100%;
        box-sizing: border-box;
    }

    .order-create-panel input[readonly] {
        background: var(--paper);
        font-weight: 700;
    }

    .order-items-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }

    .order-items-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 13px;
    }

    .order-item-row {
        display: grid;
        grid-template-columns: 1.1fr 1.6fr .7fr 1fr 1.2fr auto;
        gap: 12px;
        align-items: end;
        padding: 16px;
        margin-bottom: 10px;
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 8px;
    }

    .order-item-row .field {
        min-width: 0;
        margin: 0;
    }

    .order-item-row .remove-item {
        height: 38px;
        min-width: 38px;
        color: var(--danger);
        border-color: var(--line);
    }

    @media (max-width: 900px) {
        .order-item-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .order-item-row .remove-item {
            grid-column: 2;
            justify-self: end;
        }
    }

    @media (max-width: 560px) {
        .order-items-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .order-item-row {
            grid-template-columns: 1fr;
        }

        .order-item-row .remove-item {
            grid-column: 1;
            justify-self: stretch;
            width: 100%;
        }

        .order-create-panel .modal-foot {
            flex-wrap: wrap;
        }

        .order-create-panel .modal-foot > * {
            flex: 1;
            text-align: center;
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
//document.addEventListener('DOMContentLoaded', function () {
  @php
    $productData = $products->map(function ($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'price' => $p->price,
        ];
    })->values();

    $serviceData = $services->map(function ($s) {
        return [
            'id' => $s->id,
            'name' => $s->name,
            'price' => $s->price,
        ];
    })->values();
@endphp
const products = {{ Illuminate\Support\Js::from($productData) }};
const services = {{ Illuminate\Support\Js::from($serviceData) }};

    const container = document.getElementById('orderItemsContainer');
    const addItemBtn = document.getElementById('addItemBtn');

    let itemIndex = 1;

    function populateItemSelect(select, type) {
        select.innerHTML = '<option value="">Select ' + type + '</option>';

        const data = type === 'product' ? products : services;

        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name + ' (GH₵ ' + item.price + ')';
            option.dataset.price = item.price;
            select.appendChild(option);
        });

        select.disabled = false;
    }

    function updateTotals() {
        let subtotal = 0;

        container.querySelectorAll('.order-item-row').forEach(row => {
            const quantity = parseInt(
                row.querySelector('[name$="[quantity]"]').value,
                10
            ) || 0;

            const price = parseFloat(
                row.querySelector('[name$="[unit_price]"]').value
            ) || 0;

            subtotal += quantity * price;
        });

        const tax = parseFloat(document.getElementById('taxInput').value) || 0;
        const shipping = parseFloat(document.getElementById('shippingInput').value) || 0;
        const discount = parseFloat(document.getElementById('discountInput').value) || 0;

        const total = Math.max(0, subtotal + tax + shipping - discount);

        document.getElementById('subtotalInput').value = subtotal.toFixed(2);
        document.getElementById('totalInput').value = total.toFixed(2);
    }

    function bindRowEvents(row) {
        const typeSelect = row.querySelector('.item-type');
        const itemSelect = row.querySelector('.item-select');
        const quantityInput = row.querySelector('[name$="[quantity]"]');
        const priceInput = row.querySelector('[name$="[unit_price]"]');
        const removeButton = row.querySelector('.remove-item');

        typeSelect.addEventListener('change', function () {
            if (this.value) {
                populateItemSelect(itemSelect, this.value);
            } else {
                itemSelect.innerHTML = '<option value="">Select item type first</option>';
                itemSelect.disabled = true;
                priceInput.value = '';
            }

            updateTotals();
        });

        itemSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];

            if (selectedOption && selectedOption.dataset.price !== undefined) {
                priceInput.value = selectedOption.dataset.price;
            }

            updateTotals();
        });

        quantityInput.addEventListener('input', updateTotals);
        priceInput.addEventListener('input', updateTotals);

        removeButton.addEventListener('click', function () {
            if (container.querySelectorAll('.order-item-row').length > 1) {
                row.remove();
                updateTotals();
            }
        });
    }

    bindRowEvents(container.querySelector('.order-item-row'));

    addItemBtn.addEventListener('click', function () {
        const index = itemIndex++;

        const row = document.createElement('div');
        row.className = 'order-item-row';

        row.innerHTML = `
            <div class="field">
                <label>Type</label>
                <select name="items[${index}][type]" class="item-type" required>
                    <option value="">Select Type</option>
                    <option value="product">Product</option>
                    <option value="service">Service</option>
                </select>
            </div>

            <div class="field">
                <label>Product / Service</label>
                <select name="items[${index}][id]" class="item-select" required disabled>
                    <option value="">Select item type first</option>
                </select>
            </div>

            <div class="field">
                <label>Quantity</label>
                <input type="number" name="items[${index}][quantity]" value="1" min="1" required>
            </div>

            <div class="field">
                <label>Unit Price (GH₵)</label>
                <input type="number" step="0.01" name="items[${index}][unit_price]" min="0" required>
            </div>

            <div class="field">
                <label>Attributes (JSON)</label>
                <input type="text" name="items[${index}][selected_attributes]" placeholder='{"color": "Black"}'>
            </div>

            <button type="button" class="btn btn-outline btn-sm remove-item"
                    aria-label="Remove item" title="Remove item">✕</button>
        `;

        container.appendChild(row);
        bindRowEvents(row);
        updateTotals();
    });

    ['taxInput', 'shippingInput', 'discountInput'].forEach(id => {
        document.getElementById(id).addEventListener('input', updateTotals);
    });

    updateTotals();
//});
</script>
@endpush
