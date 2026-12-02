@extends('dashboard.layout')

@section('title', 'Edit Order')
@section('page-title', 'Edit Order')

@section('content')
    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
            @csrf @method('PUT')
            
            <div class="form-grid">
                <div class="field full">
                    <label>Customer</label>
                    <select name="customer_id" required>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ $order->customer_id == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="refunded" {{ $order->status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>

                <div class="field">
                    <label>Payment Status</label>
                    <select name="payment_status" required>
                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="partial" {{ $order->payment_status === 'partial' ? 'selected' : '' }}>Partial</option>
                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>

                <div class="field">
                    <label>Shipping (GH₵)</label>
                    <input type="number" step="0.01" name="shipping" value="{{ $order->shipping }}" min="0">
                </div>

                <div class="field">
                    <label>Discount (GH₵)</label>
                    <input type="number" step="0.01" name="discount" value="{{ $order->discount }}" min="0">
                </div>

                <div class="field full">
                    <label>Notes</label>
                    <textarea name="notes" rows="2">{{ $order->notes }}</textarea>
                </div>

                <div class="field full">
                    <label>Admin Notes</label>
                    <textarea name="admin_notes" rows="2">{{ $order->admin_notes }}</textarea>
                </div>

                <div class="field full">
                    <label>Billing Address (JSON)</label>
                    <textarea name="billing_address" rows="3">{{ $order->billing_address ? json_encode($order->billing_address, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>

                <div class="field full">
                    <label>Shipping Address (JSON)</label>
                    <textarea name="shipping_address" rows="3">{{ $order->shipping_address ? json_encode($order->shipping_address, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Order</button>
            </div>
        </form>
    </div>
@endsection