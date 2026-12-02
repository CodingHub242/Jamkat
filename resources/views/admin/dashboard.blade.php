@extends('dashboard.layout')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Stats Cards --}}
    <div class="stat-grid">
        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(255,138,24,.13);color:var(--orange);">◉</div>
            </div>
            <div class="stat-value">{{ $stats['total_customers'] }}</div>
            <div class="stat-label">Total Customers</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(255,138,24,.13);color:var(--orange);">▤</div>
            </div>
            <div class="stat-value">{{ $stats['total_orders'] }}</div>
            <div class="stat-label">Total Orders</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(31,157,85,.13);color:#1f9d55;">💰</div>
            </div>
            <div class="stat-value">GH₵ {{ number_format($stats['total_revenue'], 2) }}</div>
            <div class="stat-label">Total Revenue</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(31,157,85,.13);color:#1f9d55;">💰</div>
            </div>
            <div class="stat-value">GH₵ {{ number_format($stats['monthly_revenue'], 2) }}</div>
            <div class="stat-label">This Month</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(13,32,57,.13);color:var(--navy2);">⌁</div>
            </div>
            <div class="stat-value">{{ $stats['total_products'] }}</div>
            <div class="stat-label">Products</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(13,32,57,.13);color:var(--navy2);">⚙</div>
            </div>
            <div class="stat-value">{{ $stats['total_services'] }}</div>
            <div class="stat-label">Services</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(255,138,24,.13);color:var(--orange);">▣</div>
            </div>
            <div class="stat-value">{{ $stats['total_categories'] }}</div>
            <div class="stat-label">Categories</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(19,27,41,.13);color:#1f9d55;">⚒</div>
            </div>
            <div class="stat-value">{{ $stats['total_training_courses'] }}</div>
            <div class="stat-label">Training Courses</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(19,27,41,.13);color:#1f9d55;">📚</div>
            </div>
            <div class="stat-value">{{ $stats['total_enrollments'] }}</div>
            <div class="stat-label">Enrollments</div>
        </article>
    </div>

    {{-- Charts Row --}}
    <div class="dash-grid" style="margin-bottom: 24px;">
        <div class="panel">
            <div class="panel-head">
                <h3>Revenue (Last 6 Months)</h3>
            </div>
            <canvas id="revenueChart" height="120"></canvas>
        </div>

        <div class="panel">
            <div class="panel-head">
                <h3>Orders by Status</h3>
            </div>
            <canvas id="ordersStatusChart" height="200"></canvas>
        </div>
    </div>

    {{-- Quick Lists --}}
    <div class="dash-grid" style="grid-template-columns: 1fr 1fr 1fr;">
        <div class="panel">
            <div class="panel-head">
                <h3>Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}">View all →</a>
            </div>
            @if($recentOrders->isEmpty())
                <p class="muted" style="text-align:center;padding:20px;">No orders yet</p>
            @else
                <div style="overflow-x:auto;">
                    <table class="dash-table" style="font-size:12px;">
                        <thead>
                            <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders->take(5) as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td class="muted">{{ $order->customer->name ?? 'N/A' }}</td>
                                    <td>GH₵ {{ number_format($order->total, 2) }}</td>
                                    <td><span class="badge badge-{{ $order->status === 'delivered' ? 'paid' : ($order->status === 'cancelled' ? 'cancelled' : 'pending') }}">{{ ucfirst($order->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel">
            <div class="panel-head">
                <h3>Recent Customers</h3>
                <a href="{{ route('admin.customers.index') }}">View all →</a>
            </div>
            @if($recentCustomers->isEmpty())
                <p class="muted" style="text-align:center;padding:20px;">No customers yet</p>
            @else
                <div style="overflow-x:auto;">
                    <table class="dash-table" style="font-size:12px;">
                        <thead>
                            <tr><th>Name</th><th>Email</th><th>Orders</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($recentCustomers->take(5) as $customer)
                                <tr>
                                    <td><strong>{{ $customer->name }}</strong></td>
                                    <td class="muted">{{ $customer->email }}</td>
                                    <td>{{ $customer->orders_count }}</td>
                                    <td><span class="badge badge-{{ $customer->status === 'active' ? 'paid' : 'pending' }}">{{ ucfirst($customer->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel">
            <div class="panel-head">
                <h3>Recent Enrollments</h3>
                <a href="{{ route('admin.training.courses.index') }}">View all →</a>
            </div>
            @if($recentEnrollments->isEmpty())
                <p class="muted" style="text-align:center;padding:20px;">No enrollments yet</p>
            @else
                <div style="overflow-x:auto;">
                    <table class="dash-table" style="font-size:12px;">
                        <thead>
                            <tr><th>Student</th><th>Course</th><th>Status</th><th>Progress</th></tr>
                        </thead>
                        <tbody>
                            @foreach($recentEnrollments->take(5) as $enrollment)
                                <tr>
                                    <td><strong>{{ $enrollment->user->name }}</strong></td>
                                    <td class="muted">{{ $enrollment->course->title }}</td>
                                    <td><span class="badge badge-{{ $enrollment->status === 'active' ? 'paid' : 'pending' }}">{{ ucfirst($enrollment->status) }}</span></td>
                                    <td>{{ $enrollment->progress_percentage }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Top Products --}}
    <div class="panel" style="margin-top: 24px;">
        <div class="panel-head">
            <h3>Top Selling Products</h3>
        </div>
        @if($topProducts->isEmpty())
            <p class="muted" style="text-align:center;padding:20px;">No sales data yet</p>
        @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr><th>Product</th><th>Category</th><th>Price</th><th>Units Sold</th></tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $product)
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td class="muted">{{ $product->category->name ?? 'N/A' }}</td>
                                <td>GH₵ {{ number_format($product->price, 2) }}</td>
                                <td>{{ $product->total_sold }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function() {
    const ink = '#101d2d';
    const muted = '#657286';
    const orange = '#ff8a18';
    const orange2 = '#ffad42';
    const line = '#e4e9f0';

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const data = @json($monthlyRevenue);
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: data.map(d => d.label),
                datasets: [{
                    label: 'Revenue (GHS)',
                    data: data.map(d => d.revenue),
                    borderColor: orange,
                    backgroundColor: 'rgba(255,138,24,.12)',
                    fill: true,
                    tension: .38,
                    borderWidth: 3,
                    pointBackgroundColor: orange2,
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: muted } },
                    y: { grid: { color: line }, ticks: { color: muted }, beginAtZero: true }
                }
            }
        });
    }

    // Orders Status Chart
    const ordersCtx = document.getElementById('ordersStatusChart');
    if (ordersCtx) {
        const data = @json($ordersByStatus);
        new Chart(ordersCtx, {
            type: 'doughnut',
            data: {
                labels: data.map(d => ucfirst(d.status)),
                datasets: [{
                    data: data.map(d => d.count),
                    backgroundColor: [orange, orange2, '#0d2039', '#657286', '#1f9d55', '#c0392b'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: ink, boxWidth: 12, padding: 14, font: { size: 12 } }
                    }
                }
            }
        });
    }
})();
</script>
@endpush