@extends('dashboard.layout')

@section('title', 'Customers')
@section('page-title', 'Customers')

@push('styles')
<style>
    .customers-page .page-head {
        margin-bottom: 24px;
    }

    .customers-page .customer-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .customers-page .filter-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        flex-wrap: wrap;
    }

    .customers-page .filter-form input {
        flex: 1;
        min-width: 220px;
    }

    .customers-page .filter-form select {
        min-width: 150px;
    }

    .customers-page .customer-count {
        color: var(--muted);
        font-size: 12px;
        white-space: nowrap;
    }

    .customers-page .customer-identity {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .customers-page .customer-avatar {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #edf1f5;
        color: #34465d;
        font-size: 13px;
        font-weight: 700;
        object-fit: cover;
    }

    .customers-page .customer-name {
        display: block;
        color: var(--ink);
        font-size: 12px;
        font-weight: 700;
    }

    .customers-page .customer-subtitle {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-top: 3px;
    }

    .customers-page .customer-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .customers-page .status-active {
        background: #eaf5ef;
        color: #26764f;
    }

    .customers-page .status-inactive {
        background: #f0f2f5;
        color: #667386;
    }

    .customers-page .status-blocked {
        background: #fbeeee;
        color: #ad4545;
    }

    .customers-page .empty-state {
        padding: 55px 20px;
        text-align: center;
        color: var(--muted);
    }

    .customers-page .empty-state strong {
        display: block;
        color: var(--ink);
        font-size: 14px;
        margin-bottom: 6px;
    }

    .customers-page .table-footer {
        padding-top: 18px;
    }

    @media(max-width: 650px) {
        .customers-page .customer-toolbar,
        .customers-page .filter-form {
            width: 100%;
        }

        .customers-page .filter-form {
            display: grid;
            grid-template-columns: 1fr;
        }

        .customers-page .filter-form input,
        .customers-page .filter-form select {
            width: 100%;
            min-width: 0;
        }

        .customers-page .customer-toolbar > a {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

<div class="customers-page">

    <div class="page-head">
        <div>
            <h2>Customer Directory</h2>
            <p>Manage customer accounts, contact information and activity.</p>
        </div>

        <a href="{{ route('admin.customers.create') }}"
           class="btn btn-primary">
            + Add Customer
        </a>
    </div>

    <div class="panel">

        <div class="customer-toolbar">

            <form method="GET"
                  action="{{ route('admin.customers.index') }}"
                  class="filter-form">

                <input
                    type="search"
                    name="search"
                    placeholder="Search customers..."
                    value="{{ request('search') }}"
                >

                <select name="status">
                    <option value="">All Statuses</option>

                    <option value="active"
                        {{ request('status') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="inactive"
                        {{ request('status') === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>

                    <option value="blocked"
                        {{ request('status') === 'blocked' ? 'selected' : '' }}>
                        Blocked
                    </option>
                </select>

                <button type="submit" class="btn btn-primary btn-sm">
                    Apply Filters
                </button>

                @if(request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('admin.customers.index') }}"
                       class="btn btn-outline btn-sm">
                        Clear
                    </a>
                @endif

            </form>

            <span class="customer-count">
                {{ $customers->total() }}
                {{ \Illuminate\Support\Str::plural('customer', $customers->total()) }}
            </span>

        </div>

        @if($customers->isEmpty())

            <div class="empty-state">
                <strong>No customers found</strong>
                <span>Try adjusting your search or filter criteria.</span>
            </div>

        @else

            <div style="overflow-x:auto;">

                <table class="dash-table">

                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Orders</th>
                            <th>Total Spent</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($customers as $customer)

                            <tr>

                                <td>
                                    <div class="customer-identity">

                                        @if($customer->avatar)
                                            <img
                                                src="{{ asset($customer->avatar) }}"
                                                alt=""
                                                class="customer-avatar"
                                            >
                                        @else
                                            <div class="customer-avatar">
                                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <span class="customer-name">
                                                {{ $customer->name }}
                                            </span>

                                            <span class="customer-subtitle">
                                                Customer account
                                            </span>
                                        </div>

                                    </div>
                                </td>

                                <td class="muted">
                                    {{ $customer->email }}
                                </td>

                                <td class="muted">
                                    {{ $customer->phone ?? '—' }}
                                </td>

                                <td>
                                    {{ number_format($customer->orders_count) }}
                                </td>

                                <td>
                                    <strong>
                                        GH₵ {{ number_format($customer->orders_sum_total ?? 0, 2) }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="badge status-{{ in_array($customer->status, ['active', 'inactive', 'blocked'], true) ? $customer->status : 'inactive' }}">
                                        {{ ucfirst($customer->status) }}
                                    </span>
                                </td>

                                <td class="muted">
                                    {{ $customer->created_at->format('M d, Y') }}
                                </td>

                                <td>
                                    <div class="customer-actions">

                                        <a href="{{ route('admin.customers.show', $customer) }}"
                                           class="btn btn-outline btn-sm">
                                            View
                                        </a>

                                        <a href="{{ route('admin.customers.edit', $customer) }}"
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

            <div class="table-footer">
                {{ $customers->withQueryString()->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
