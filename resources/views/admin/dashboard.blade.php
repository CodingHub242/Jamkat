@extends('dashboard.layout')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h2>Overview</h2>
            <p>A summary of activity across your Jamkat store.</p>
        </div>
        <div style="color:var(--admin-muted);font-size:12px;font-weight:600;">
            {{ now()->format('l, d F Y') }}
        </div>
    </div>

    {{-- Key business figures --}}
    <section class="overview-grid" aria-label="Business overview">
        <article class="overview-card">
            <div class="overview-label"><span class="overview-mark"></span> Total customers</div>
            <div class="overview-value">{{ number_format($stats['total_customers']) }}</div>
            <div class="overview-note">Registered customers</div>
        </article>
        <article class="overview-card">
            <div class="overview-label"><span class="overview-mark"></span> Total orders</div>
            <div class="overview-value">{{ number_format($stats['total_orders']) }}</div>
            <div class="overview-note">Orders received</div>
        </article>
        <article class="overview-card overview-card--revenue">
            <div class="overview-label"><span class="overview-mark"></span> Total revenue</div>
            <div class="overview-value overview-currency">GH₵ {{ number_format($stats['total_revenue'], 2) }}</div>
            <div class="overview-note">Revenue to date</div>
        </article>
        <article class="overview-card">
            <div class="overview-label"><span class="overview-mark"></span> Revenue this month</div>
            <div class="overview-value overview-currency">GH₵ {{ number_format($stats['monthly_revenue'], 2) }}</div>
            <div class="overview-note">Current month</div>
        </article>
    </section>

    {{-- Catalogue and learning totals --}}
    <section class="secondary-stats" aria-label="Catalogue and training totals">
        <div class="secondary-stat"><span>Products</span><strong>{{ number_format($stats['total_products']) }}</strong></div>
        <div class="secondary-stat"><span>Services</span><strong>{{ number_format($stats['total_services']) }}</strong></div>
        <div class="secondary-stat"><span>Categories</span><strong>{{ number_format($stats['total_categories']) }}</strong></div>
        <div class="secondary-stat"><span>Training courses</span><strong>{{ number_format($stats['total_training_courses']) }}</strong></div>
        <div class="secondary-stat"><span>Enrollments</span><strong>{{ number_format($stats['total_enrollments']) }}</strong></div>
    </section>

    {{-- Performance charts --}}
    <section class="dash-grid charts-grid">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Revenue performance</h3>
                    <p class="panel-subtitle">Monthly revenue over the last six months</p>
                </div>
                <span class="panel-period">6 months</span>
            </div>
            <div class="chart-wrap chart-wrap--revenue">
                <canvas id="revenueChart" aria-label="Revenue over the last six months" role="img"></canvas>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Orders by status</h3>
                    <p class="panel-subtitle">Current order distribution</p>
                </div>
            </div>
            <div class="chart-wrap chart-wrap--status">
                <canvas id="ordersStatusChart" aria-label="Orders by status" role="img"></canvas>
            </div>
        </div>
    </section>

    {{-- Recent activity --}}
    <section class="activity-grid">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Recent orders</h3>
                    <p class="panel-subtitle">The latest orders placed</p>
                </div>
                <a href="{{ route('admin.orders.index') }}">View all</a>
            </div>
            @if($recentOrders->isEmpty())
                <p class="empty-state">No orders have been placed yet.</p>
            @else
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($recentOrders->take(5) as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td>{{ $order->customer->name ?? 'N/A' }}</td>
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
                <div>
                    <h3>Recent customers</h3>
                    <p class="panel-subtitle">Recently registered customers</p>
                </div>
                <a href="{{ route('admin.customers.index') }}">View all</a>
            </div>
            @if($recentCustomers->isEmpty())
                <p class="empty-state">No customers have registered yet.</p>
            @else
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead><tr><th>Name</th><th>Email</th><th>Orders</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($recentCustomers->take(5) as $customer)
                                <tr>
                                    <td><strong>{{ $customer->name }}</strong></td>
                                    <td>{{ $customer->email }}</td>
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
                <div>
                    <h3>Recent enrollments</h3>
                    <p class="panel-subtitle">Latest training activity</p>
                </div>
                <a href="{{ route('admin.training.courses.index') }}">View courses</a>
            </div>
            @if($recentEnrollments->isEmpty())
                <p class="empty-state">No training enrollments yet.</p>
            @else
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead><tr><th>Student</th><th>Course</th><th>Status</th><th>Progress</th></tr></thead>
                        <tbody>
                            @foreach($recentEnrollments->take(5) as $enrollment)
                                <tr>
                                    <td><strong>{{ $enrollment->user->name }}</strong></td>
                                    <td>{{ $enrollment->course->title }}</td>
                                    <td><span class="badge badge-{{ $enrollment->status === 'active' ? 'paid' : 'pending' }}">{{ ucfirst($enrollment->status) }}</span></td>
                                    <td>{{ $enrollment->progress_percentage }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    {{-- Best-selling products --}}
    <section class="panel top-products-panel">
        <div class="panel-head">
            <div>
                <h3>Top-selling products</h3>
                <p class="panel-subtitle">Products ranked by units sold</p>
            </div>
            <a href="{{ route('admin.products.index') }}">Manage products</a>
        </div>
        @if($topProducts->isEmpty())
            <p class="empty-state">There is no product sales data yet.</p>
        @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Units sold</th></tr></thead>
                    <tbody>
                        @foreach($topProducts as $product)
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->category->name ?? 'N/A' }}</td>
                                <td>GH₵ {{ number_format($product->price, 2) }}</td>
                                <td>{{ number_format($product->total_sold) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('styles')
<style>
    .overview-grid {
        display: grid; grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 13px; margin-bottom: 13px;
    }
    .overview-card {
        min-width: 0; padding: 18px 19px 17px; background: #fff;
        border: 1px solid var(--admin-line); border-radius: 7px;
        box-shadow: var(--admin-shadow);
    }
    .overview-label {
        display: flex; align-items: center; gap: 8px; color: #647387;
        font-size: 11px; font-weight: 700; letter-spacing: .2px;
    }
    .overview-mark { width: 7px; height: 7px; border-radius: 2px; background: #aab5c2; }
    .overview-card--revenue .overview-mark { background: var(--admin-orange); }
    .overview-value {
        margin-top: 15px; color: var(--admin-ink);
        font: 800 29px/1.1 'Manrope',sans-serif; letter-spacing: -1.1px;
        overflow-wrap: anywhere;
    }
    .overview-currency { font-size: clamp(20px,2vw,27px); letter-spacing: -.8px; }
    .overview-note { margin-top: 7px; color: #8995a5; font-size: 11px; }
    .secondary-stats {
        display: grid; grid-template-columns: repeat(5,minmax(0,1fr));
        margin-bottom: 22px; background: #fff; border: 1px solid var(--admin-line);
        border-radius: 7px; box-shadow: var(--admin-shadow);
    }
    .secondary-stat {
        display: flex; align-items: center; justify-content: space-between;
        gap: 8px; min-width: 0; padding: 13px 16px;
        border-right: 1px solid var(--admin-line);
    }
    .secondary-stat:last-child { border-right: 0; }
    .secondary-stat span { color: #758397; font-size: 11px; font-weight: 600; }
    .secondary-stat strong { color: var(--admin-ink); font: 700 17px 'Manrope',sans-serif; }
    .dash-grid { display: grid; grid-template-columns: minmax(0,1.65fr) minmax(280px,1fr); gap: 14px; margin-bottom: 14px; }
    .charts-grid .panel { min-height: 310px; }
    .panel-subtitle { margin: 5px 0 0; color: #8995a5; font-size: 11px; }
    .panel-period { padding: 5px 8px; border: 1px solid var(--admin-line); border-radius: 4px; color: #748195; font-size: 10px; font-weight: 700; }
    .chart-wrap { position: relative; width: 100%; }
    .chart-wrap--revenue { height: 225px; }
    .chart-wrap--status { height: 225px; max-width: 330px; margin: 0 auto; }
    .activity-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 14px; margin-bottom: 14px; }
    .activity-grid .panel { min-width: 0; }
    .activity-grid .panel:last-child { grid-column: 1/-1; }
    .table-wrap { width: 100%; overflow-x: auto; }
    .table-wrap .dash-table { min-width: 520px; }
    .empty-state { margin: 0; padding: 25px 12px; color: #8995a5; text-align: center; font-size: 12px; }
    .top-products-panel { margin-top: 0; }
    @media (max-width: 1200px) {
        .overview-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
        .secondary-stats { grid-template-columns: repeat(3,minmax(0,1fr)); }
        .secondary-stat:nth-child(3) { border-right: 0; }
        .secondary-stat:nth-child(n+4) { border-top: 1px solid var(--admin-line); }
    }
    @media (max-width: 850px) {
        .dash-grid { grid-template-columns: 1fr; }
        .activity-grid { grid-template-columns: 1fr; }
        .activity-grid .panel:last-child { grid-column: auto; }
    }
    @media (max-width: 560px) {
        .overview-grid { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 9px; }
        .overview-card { padding: 14px 13px; }
        .overview-value { font-size: 24px; }
        .overview-currency { font-size: 18px; }
        .secondary-stats { grid-template-columns: repeat(2,minmax(0,1fr)); }
        .secondary-stat { padding: 12px; border-top: 1px solid var(--admin-line); }
        .secondary-stat:nth-child(odd) { border-right: 1px solid var(--admin-line); }
        .secondary-stat:nth-child(even) { border-right: 0; }
        .secondary-stat:last-child { grid-column: 1/-1; border-right: 0; }
        .chart-wrap--revenue, .chart-wrap--status { height: 205px; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const revenueCanvas = document.getElementById('revenueChart');
    const statusCanvas = document.getElementById('ordersStatusChart');

    const palette = {
        orange: '#ed861b',
        orangeLight: 'rgba(237,134,27,.10)',
        navy: '#23364d',
        muted: '#8290a2',
        grid: '#edf0f4',
        green: '#39866a',
        red: '#bd6262',
        blue: '#6686a8'
    };

    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = palette.muted;

    if (revenueCanvas) {
        const revenueData = @json($monthlyRevenue);
        new Chart(revenueCanvas, {
            type: 'line',
            data: {
                labels: revenueData.map(item => item.label),
                datasets: [{
                    label: 'Revenue',
                    data: revenueData.map(item => item.revenue),
                    borderColor: palette.orange,
                    backgroundColor: palette.orangeLight,
                    fill: true,
                    tension: .32,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: palette.orange,
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#172536',
                        padding: 11,
                        displayColors: false,
                        callbacks: {
                            label: context => ' GH₵ ' + Number(context.parsed.y || 0).toLocaleString('en-GH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false }, ticks: { maxRotation: 0, font: { size: 10 } } },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: palette.grid, drawTicks: false },
                        ticks: {
                            padding: 9,
                            font: { size: 10 },
                            callback: value => '₵' + Number(value).toLocaleString('en-GH')
                        }
                    }
                }
            }
        });
    }

    if (statusCanvas) {
        const statusData = @json($ordersByStatus);
        const statusColors = [palette.orange, palette.navy, palette.green, palette.blue, palette.red, '#a4adb8'];
        const labels = statusData.map(item => String(item.status).replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase()));

        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [{
                    data: statusData.map(item => item.count),
                    backgroundColor: statusData.map((item, index) => statusColors[index % statusColors.length]),
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 7, boxHeight: 7, padding: 15, font: { size: 10 } }
                    },
                    tooltip: { backgroundColor: '#172536', padding: 10 }
                }
            }
        });
    }
})();
</script>
@endpush
