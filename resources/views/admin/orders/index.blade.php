@extends('dashboard.layout')

@section('title', 'Orders')
@section('page-title', 'Orders')

@push('styles')
<style>
    .orders-page .orders-heading {
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
        gap:16px;
        margin-bottom:24px;
    }

    .orders-page .orders-heading h2 {
        margin:0 0 5px;
        font-size:23px;
        font-weight:700;
    }

    .orders-page .orders-heading p {
        margin:0;
        color:var(--muted);
        font-size:12px;
    }

    .orders-page .filter-panel {
        padding:18px;
        margin-bottom:18px;
    }

    .orders-page .filter-grid {
        display:grid;
        grid-template-columns:2fr repeat(4, 1fr) auto;
        gap:12px;
        align-items:end;
    }

    .orders-page .filter-field label {
        display:block;
        margin-bottom:7px;
        font-size:11px;
        font-weight:600;
        color:var(--muted);
    }

    .orders-page .filter-field input,
    .orders-page .filter-field select {
        width:100%;
        min-width:0;
        height:40px;
    }

    .orders-page .table-panel {
        padding:0;
        overflow:hidden;
    }

    .orders-page .table-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:18px 20px;
        border-bottom:1px solid var(--line);
    }

    .orders-page .table-heading h3 {
        margin:0;
        font-size:14px;
        font-weight:700;
    }

    .orders-page .table-heading span {
        color:var(--muted);
        font-size:11px;
    }

    .orders-page .dash-table {
        width:100%;
        border-collapse:collapse;
        min-width:850px;
    }

    .orders-page .dash-table th {
        padding:13px 16px;
        text-align:left;
        background:var(--paper);
        color:var(--muted);
        font-size:10px;
        font-weight:700;
        text-transform:uppercase;
        letter-spacing:.5px;
        white-space:nowrap;
    }

    .orders-page .dash-table td {
        padding:15px 16px;
        border-bottom:1px solid var(--line);
        font-size:12px;
        vertical-align:middle;
    }

    .orders-page .dash-table tbody tr:last-child td {
        border-bottom:0;
    }

    .orders-page .dash-table tbody tr:hover {
        background:rgba(0,0,0,.015);
    }

    .orders-page .order-number {
        font-weight:700;
        color:var(--ink);
    }

    .orders-page .customer-name {
        display:block;
        font-weight:600;
        color:var(--ink);
    }

    .orders-page .customer-email {
        display:block;
        margin-top:4px;
        font-size:10px;
        color:var(--muted);
    }

    .orders-page .order-total {
        font-weight:700;
        white-space:nowrap;
    }

    .orders-page .order-actions {
        display:flex;
        gap:6px;
    }

    .orders-page .order-actions .btn {
        padding:6px 10px;
        font-size:10px;
    }

    .orders-page .pagination-wrap {
        padding:16px 20px;
        border-top:1px solid var(--line);
    }

    .orders-page .empty-state {
        text-align:center;
        padding:55px 20px;
    }

    .orders-page .empty-state h3 {
        font-size:15px;
        margin:12px 0 6px;
    }

    .orders-page .empty-state p {
        color:var(--muted);
        font-size:12px;
        margin:0;
    }

    @media(max-width:1000px) {
        .orders-page .filter-grid {
            grid-template-columns:repeat(3,1fr);
        }
    }

    @media(max-width:600px) {
        .orders-page .orders-heading {
            align-items:flex-start;
            flex-direction:column;
        }

        .orders-page .filter-grid {
            grid-template-columns:1fr 1fr;
        }

        .orders-page .filter-grid .search-field,
        .orders-page .filter-grid .filter-submit {
            grid-column:1/-1;
        }
    }
</style>
@endpush

@section('content')

<div class="orders-page">

    <div class="orders-heading">
        <div>
            <h2>Orders</h2>
            <p>Review and manage customer transactions.</p>
        </div>

        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
            + Create Order
        </a>
    </div>

    <div class="panel filter-panel">

        <form method="GET">

            <div class="filter-grid">

                <div class="filter-field search-field">
                    <label>Search Orders</label>
                    <input
                        type="search"
                        name="search"
                        placeholder="Order number or customer..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="filter-field">
                    <label>Order Status</label>
                    <select name="status">
                        <option value="">All Statuses</option>

                        @foreach(['pending','confirmed','processing','shipped','delivered','cancelled','refunded'] as $status)
                            <option value="{{ $status }}"
                                {{ request('status') === $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label>Payment Status</label>
                    <select name="payment_status">
                        <option value="">All Payments</option>

                        @foreach(['paid','pending','partial','failed','refunded'] as $status)
                            <option value="{{ $status }}"
                                {{ request('payment_status') === $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label>From</label>
                    <input type="date" name="date_from"
                           value="{{ request('date_from') }}">
                </div>

                <div class="filter-field">
                    <label>To</label>
                    <input type="date" name="date_to"
                           value="{{ request('date_to') }}">
                </div>

                <div class="filter-submit">
                    <button type="submit" class="btn btn-primary">
                        Apply Filters
                    </button>
                </div>

            </div>

        </form>

    </div>

    <div class="panel table-panel">

        <div class="table-heading">
            <h3>Order Records</h3>
            <span>Customer transactions</span>
        </div>

        @if($orders->isEmpty())

            <div class="empty-state">
                <h3>No orders found</h3>
                <p>There are no orders matching your current search or filters.</p>
            </div>

        @else

            <div style="overflow-x:auto;">

                <table class="dash-table">

                    <thead>
                        <tr>
                            <th>Order Reference</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total Amount</th>
                            <th>Order Status</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($orders as $order)

                            <tr>

                                <td>
                                    <span class="order-number">
                                        {{ $order->order_number }}
                                    </span>
                                </td>

                                <td>
                                    <span class="customer-name">
                                        {{ $order->customer->name ?? 'N/A' }}
                                    </span>

                                    <span class="customer-email">
                                        {{ $order->customer->email ?? '' }}
                                    </span>
                                </td>

                                <td style="white-space:nowrap;">
                                    {{ $order->created_at->format('M d, Y') }}
                                    <div class="muted" style="font-size:10px;margin-top:3px;">
                                        {{ $order->created_at->format('H:i') }}
                                    </div>
                                </td>

                                <td>
                                    {{ $order->items->count() }}
                                </td>

                                <td class="order-total">
                                    GH₵ {{ number_format($order->total, 2) }}
                                </td>

                                <td>
                                    <span class="badge badge-{{ badge_class($order->status) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-{{ badge_class($order->payment_status) }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="order-actions">

                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="btn btn-outline btn-sm">
                                            View
                                        </a>

                                        <a href="{{ route('admin.orders.edit', $order) }}"
                                           class="btn btn-outline btn-sm">
                                            Edit
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="pagination-wrap">
                {{ $orders->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
