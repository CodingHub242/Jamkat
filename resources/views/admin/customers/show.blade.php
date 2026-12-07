@extends('dashboard.layout')

@section('title', $customer->name)
@section('page-title', 'Customer Details')

@push('styles')
<style>
    .customer-details .details-layout {
        display: grid;
        grid-template-columns: 290px minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }

    .customer-details .profile-card {
        text-align: center;
    }

    .customer-details .profile-top {
        padding: 12px 0 20px;
        border-bottom: 1px solid var(--line);
    }

    .customer-details .profile-avatar {
        width: 86px;
        height: 86px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #edf1f5;
        color: #34465d;
        font-size: 30px;
        font-weight: 800;
        object-fit: cover;
    }

    .customer-details .profile-top h3 {
        margin: 0 0 5px;
        font-size: 16px;
        color: var(--ink);
    }

    .customer-details .profile-email {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
        overflow-wrap: anywhere;
    }

    .customer-details .contact-list {
        display: grid;
        gap: 17px;
        padding-top: 20px;
        text-align: left;
    }

    .customer-details .contact-item span {
        display: block;
        margin-bottom: 5px;
        font-size: 10px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .customer-details .contact-item strong {
        font-size: 12px;
        font-weight: 600;
        color: var(--ink);
        overflow-wrap: anywhere;
    }

    .customer-details .details-main {
        display: grid;
        gap: 18px;
        min-width: 0;
    }

    .customer-details .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .customer-details .summary-item {
        padding: 17px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 8px;
    }

    .customer-details .summary-item span {
        display: block;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .customer-details .summary-item strong {
        display: block;
        margin-top: 8px;
        color: var(--ink);
        font-size: 20px;
        font-weight: 800;
    }

    .customer-details .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .customer-details .detail-item dt {
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .customer-details .detail-item dd {
        margin: 0;
        color: var(--ink);
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .customer-details .section-heading {
        margin: 0 0 17px;
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
    }

    .customer-details .empty-orders {
        padding: 28px 15px;
        text-align: center;
        color: var(--muted);
        font-size: 12px;
    }

    .customer-details .table-wrap {
        overflow-x: auto;
    }

    @media(max-width: 850px) {
        .customer-details .details-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 550px) {
        .customer-details .summary-grid {
            grid-template-columns: 1fr;
        }

        .customer-details .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="customer-details">

    <div class="page-head">

        <div>
            <h2>{{ $customer->name }}</h2>
            <p>
                Customer since {{ $customer->created_at->format('M d, Y') }}
            </p>
        </div>

        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">

            <span class="badge badge-{{ badge_class($customer->status) }}">
                {{ ucfirst($customer->status) }}
            </span>

            <a href="{{ route('admin.customers.edit', $customer) }}"
               class="btn btn-primary">
                Edit Customer
            </a>

        </div>

    </div>

    <div class="details-layout">

        {{-- Customer profile --}}

        <div class="panel profile-card">

            <div class="profile-top">

                @if($customer->avatar)

                    <img
                        src="{{ asset($customer->avatar) }}"
                        alt="{{ $customer->name }}"
                        class="profile-avatar"
                    >

                @else

                    <div class="profile-avatar">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>

                @endif

                <h3>{{ $customer->name }}</h3>

                <p class="profile-email">
                    {{ $customer->email }}
                </p>

            </div>

            <div class="contact-list">

                <div class="contact-item">
                    <span>Phone Number</span>
                    <strong>{{ $customer->phone ?? '—' }}</strong>
                </div>

                <div class="contact-item">
                    <span>Address</span>
                    <strong>{{ $customer->address ?? '—' }}</strong>
                </div>

                <div class="contact-item">
                    <span>Date of Birth</span>
                    <strong>
                        {{ $customer->date_of_birth?->format('M d, Y') ?? '—' }}
                    </strong>
                </div>

                <div class="contact-item">
                    <span>Gender</span>
                    <strong>
                        {{ $customer->gender ? ucfirst($customer->gender) : '—' }}
                    </strong>
                </div>

            </div>

        </div>

        {{-- Main customer information --}}

        <div class="details-main">

            {{-- Summary --}}

            <div class="summary-grid">

                <div class="summary-item">
                    <span>Total Orders</span>
                    <strong>{{ number_format($customer->orders_count) }}</strong>
                </div>

                <div class="summary-item">
                    <span>Total Spent</span>
                    <strong style="font-size:17px;">
                        GH₵ {{ number_format($customer->orders_sum_total ?? 0, 2) }}
                    </strong>
                </div>

                <div class="summary-item">
                    <span>Last Login</span>
                    <strong style="font-size:14px;">
                        {{ $customer->last_login_at?->format('M d, Y') ?? 'Never' }}
                    </strong>
                </div>

            </div>

            {{-- Account information --}}

            <div class="panel">

                <h3 class="section-heading">
                    Account Information
                </h3>

                <dl class="detail-grid">

                    <div class="detail-item">
                        <dt>Linked User Account</dt>
                        <dd>
                            {{ $customer->user
                                ? $customer->user->name . ' (' . $customer->user->email . ')'
                                : 'No linked account' }}
                        </dd>
                    </div>

                    <div class="detail-item">
                        <dt>Account Status</dt>
                        <dd>
                            <span class="badge badge-{{ badge_class($customer->status) }}">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </dd>
                    </div>

                    <div class="detail-item">
                        <dt>Last Login</dt>
                        <dd>
                            {{ $customer->last_login_at?->format('M d, Y H:i') ?? 'Never' }}
                        </dd>
                    </div>

                    <div class="detail-item">
                        <dt>Registration Date</dt>
                        <dd>
                            {{ $customer->created_at->format('M d, Y H:i') }}
                        </dd>
                    </div>

                </dl>

            </div>

            {{-- Recent orders --}}

            <div class="panel">

                <h3 class="section-heading">
                    Recent Orders
                </h3>

                @if($customer->orders->isEmpty())

                    <div class="empty-orders">
                        This customer has not placed any orders yet.
                    </div>

                @else

                    <div class="table-wrap">

                        <table class="dash-table">

                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($customer->orders->take(10) as $order)

                                    <tr>

                                        <td>
                                            <strong>{{ $order->order_number }}</strong>
                                        </td>

                                        <td class="muted">
                                            {{ $order->created_at->format('M d, Y') }}
                                        </td>

                                        <td>
                                            {{ $order->items->count() }}
                                        </td>

                                        <td>
                                            GH₵ {{ number_format($order->total, 2) }}
                                        </td>

                                        <td>
                                            <span class="badge badge-{{ $order->status === 'delivered' ? 'paid' : ($order->status === 'cancelled' ? 'cancelled' : 'pending') }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge badge-{{ $order->payment_status === 'paid' ? 'paid' : 'pending' }}">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

            </div>

            {{-- Preferences --}}

            @if($customer->preferences && count($customer->preferences))

                <div class="panel">

                    <h3 class="section-heading">
                        Customer Preferences
                    </h3>

                    <dl class="detail-grid">

                        @foreach($customer->preferences as $key => $value)

                            <div class="detail-item">

                                <dt>
                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                </dt>

                                <dd>
                                    {{ is_bool($value)
                                        ? ($value ? 'Yes' : 'No')
                                        : (is_scalar($value) ? $value : json_encode($value)) }}
                                </dd>

                            </div>

                        @endforeach

                    </dl>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
