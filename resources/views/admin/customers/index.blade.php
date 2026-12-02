@extends('dashboard.layout')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">People</span>
            <h2>Customers</h2>
            <p>Manage customer accounts.</p>
        </div>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">+ Add Customer</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="search" name="search" placeholder="Search customers..." value="{{ request('search') }}">
            <select name="status">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>

        @if($customers->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No customers found.</p>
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
                                    @if($customer->avatar)
                                        <img src="{{ asset($customer->avatar) }}" alt="" style="width:36px;height:36px;border-radius:50%;margin-right:8px;vertical-align:middle;">
                                    @endif
                                    <strong>{{ $customer->name }}</strong>
                                </td>
                                <td class="muted">{{ $customer->email }}</td>
                                <td class="muted">{{ $customer->phone ?? '—' }}</td>
                                <td>{{ $customer->orders_count }}</td>
                                <td>GH₵ {{ number_format($customer->orders_sum_total ?? 0, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $customer->status === 'active' ? 'paid' : ($customer->status === 'inactive' ? 'pending' : ($customer->status === 'blocked' ? 'cancelled' : 'pending')) }}">{{ ucfirst($customer->status) }}</span>
                                </td>
                                <td class="muted">{{ $customer->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">View</a>
                                    <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);margin-left:4px;">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $customers->links() }}
        @endif
    </div>
@endsection