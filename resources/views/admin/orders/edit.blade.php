@extends('dashboard.layout')

@section('title', 'Edit Order')
@section('page-title', 'Edit Order')

@push('styles')
<style>
    .order-edit-page {
        max-width:950px;
    }

    .order-edit-page .edit-heading {
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
        gap:15px;
        margin-bottom:22px;
    }

    .order-edit-page .edit-heading h2 {
        margin:0 0 5px;
        font-size:23px;
    }

    .order-edit-page .edit-heading p {
        margin:0;
        font-size:12px;
        color:var(--muted);
    }

    .order-edit-page .form-section {
        padding:22px 0;
        border-top:1px solid var(--line);
    }

    .order-edit-page .form-section:first-child {
        padding-top:0;
        border-top:0;
    }

    .order-edit-page .section-title {
        margin:0 0 5px;
        font-size:14px;
        font-weight:700;
    }

    .order-edit-page .section-description {
        margin:0 0 18px;
        font-size:11px;
        color:var(--muted);
    }

    .order-edit-page .field input,
    .order-edit-page .field select,
    .order-edit-page .field textarea {
        min-height:40px;
    }

    .order-edit-page .field textarea {
        resize:vertical;
    }

    .order-edit-page .form-actions {
        display:flex;
        justify-content:flex-end;
        gap:10px;
        padding-top:20px;
        border-top:1px solid var(--line);
    }

    .order-edit-page .form-hint {
        display:block;
        margin-top:6px;
        font-size:10px;
        color:var(--muted);
    }

    @media(max-width:600px) {
        .order-edit-page .edit-heading {
            flex-direction:column;
            align-items:flex-start;
        }

        .order-edit-page .form-actions {
            flex-direction:column-reverse;
        }

        .order-edit-page .form-actions .btn {
            width:100%;
            text-align:center;
        }
    }
</style>
@endpush

@section('content')

<div class="order-edit-page">

    <div class="edit-heading">

        <div>
            <h2>Edit Order</h2>
            <p>
                Update order information for {{ $order->order_number }}.
            </p>
        </div>

        <a href="{{ route('admin.orders.show', $order) }}"
           class="btn btn-outline btn-sm">
            View Order
        </a>

    </div>

    <div class="panel">

        <form method="POST"
              action="{{ route('admin.orders.update', $order) }}">

            @csrf
            @method('PUT')

            {{-- Customer --}}

            <div class="form-section">

                <h3 class="section-title">Customer Information</h3>

                <p class="section-description">
                    Select the customer associated with this order.
                </p>

                <div class="form-grid">

                    <div class="field full">

                        <label for="customer_id">Customer</label>

                        <select name="customer_id" id="customer_id" required>

                            @foreach($customers as $customer)

                                <option
                                    value="{{ $customer->id }}"
                                    {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}
                                >
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>

                            @endforeach

                        </select>

                        @error('customer_id')
                            <small class="form-hint" style="color:var(--danger);">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- Order status --}}

            <div class="form-section">

                <h3 class="section-title">Order & Payment Status</h3>

                <p class="section-description">
                    Update the current fulfilment and payment status.
                </p>

                <div class="form-grid">

                    <div class="field">

                        <label for="status">Order Status</label>

                        <select name="status" id="status" required>

                            @foreach(['pending','confirmed','processing','shipped','delivered','cancelled','refunded'] as $status)

                                <option value="{{ $status }}"
                                    {{ old('status', $order->status) === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="field">

                        <label for="payment_status">Payment Status</label>

                        <select name="payment_status" id="payment_status" required>

                            @foreach(['pending','partial','paid','failed','refunded'] as $status)

                                <option value="{{ $status }}"
                                    {{ old('payment_status', $order->payment_status) === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </div>

            {{-- Financial adjustments --}}

            <div class="form-section">

                <h3 class="section-title">Financial Adjustments</h3>

                <p class="section-description">
                    Update shipping charges and applicable discounts.
                </p>

                <div class="form-grid">

                    <div class="field">

                        <label for="shipping">Shipping Amount (GH₵)</label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="shipping"
                            id="shipping"
                            value="{{ old('shipping', $order->shipping) }}"
                        >

                    </div>

                    <div class="field">

                        <label for="discount">Discount Amount (GH₵)</label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="discount"
                            id="discount"
                            value="{{ old('discount', $order->discount) }}"
                        >

                    </div>

                </div>

            </div>

            {{-- Notes --}}

            <div class="form-section">

                <h3 class="section-title">Order Notes</h3>

                <p class="section-description">
                    Maintain customer-facing and internal order notes.
                </p>

                <div class="form-grid">

                    <div class="field full">

                        <label for="notes">Customer Notes</label>

                        <textarea
                            name="notes"
                            id="notes"
                            rows="3"
                        >{{ old('notes', $order->notes) }}</textarea>

                    </div>

                    <div class="field full">

                        <label for="admin_notes">Internal Admin Notes</label>

                        <textarea
                            name="admin_notes"
                            id="admin_notes"
                            rows="3"
                        >{{ old('admin_notes', $order->admin_notes) }}</textarea>

                        <small class="form-hint">
                            Internal notes for administrative reference.
                        </small>

                    </div>

                </div>

            </div>

            {{-- Addresses --}}

            <div class="form-section">

                <h3 class="section-title">Address Information</h3>

                <p class="section-description">
                    Update the billing and shipping address records.
                </p>

                <div class="form-grid">

                    <div class="field full">

                        <label for="billing_address">
                            Billing Address (JSON)
                        </label>

                        <textarea
                            name="billing_address"
                            id="billing_address"
                            rows="5"
                        >{{ old('billing_address', $order->billing_address ? json_encode($order->billing_address, JSON_PRETTY_PRINT) : '') }}</textarea>

                        @error('billing_address')
                            <small class="form-hint" style="color:var(--danger);">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="field full">

                        <label for="shipping_address">
                            Shipping Address (JSON)
                        </label>

                        <textarea
                            name="shipping_address"
                            id="shipping_address"
                            rows="5"
                        >{{ old('shipping_address', $order->shipping_address ? json_encode($order->shipping_address, JSON_PRETTY_PRINT) : '') }}</textarea>

                        @error('shipping_address')
                            <small class="form-hint" style="color:var(--danger);">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- Actions --}}

            <div class="form-actions">

                <a href="{{ route('admin.orders.show', $order) }}"
                   class="btn btn-outline">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Order Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
