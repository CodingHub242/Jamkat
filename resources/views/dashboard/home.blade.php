@extends('dashboard.layout')

@section('title', 'Dashboard Home')
@section('page-title', 'Dashboard')

@section('content')

    {{-- ===== Stat cards ===== --}}
    <div class="stat-grid">

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon">◉</div>
                <span class="stat-trend">+12.4%</span>
            </div>
            <div class="stat-value">1,284</div>
            <div class="stat-label">Total Customers</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon">⚒</div>
                <span class="stat-trend">+8.1%</span>
            </div>
            <div class="stat-value">356</div>
            <div class="stat-label">Total Students</div>
        </article>

        <article class="card stat-card">
            <div class="stat-top">
                <div class="stat-icon">▤</div>
                <span class="stat-trend">+5.7%</span>
            </div>
            <div class="stat-value">2,910</div>
            <div class="stat-label">Total Orders</div>
        </article>

    </div>

    {{-- ===== Charts ===== --}}
    <div class="dash-grid">

        <div class="panel">
            <div class="panel-head">
                <h3>Orders overview</h3>
                <span class="muted" style="font-size:12px;font-weight:700;">Last 6 months</span>
            </div>
            <canvas id="ordersChart" height="120"></canvas>
        </div>

        <div class="panel">
            <div class="panel-head">
                <h3>Sales by category</h3>
            </div>
            <canvas id="categoryChart" height="200"></canvas>
        </div>

    </div>

    {{-- ===== Recent orders ===== --}}
    <div class="panel">
        <div class="panel-head">
            <h3>Recent orders</h3>
            <a href="{{ route('dashboard.products') }}">View all →</a>
        </div>

        <div style="overflow-x:auto;">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['#ORD-2041', 'Ama Mensah', '3 items', 'GH₵ 480.00', 'paid', 'Today, 10:24'],
                        ['#ORD-2040', 'Kofi Boateng', '1 item', 'GH₵ 129.00', 'pending', 'Today, 09:15'],
                        ['#ORD-2039', 'Efua Owusu', '5 items', 'GH₵ 915.50', 'paid', 'Yesterday'],
                        ['#ORD-2038', 'Yaw Asante', '2 items', 'GH₵ 260.00', 'cancelled', 'Yesterday'],
                        ['#ORD-2037', 'Akua Sarpong', '4 items', 'GH₵ 640.00', 'paid', '2 days ago'],
                    ] as $o)
                        <tr>
                            <td><strong>{{ $o[0] }}</strong></td>
                            <td>{{ $o[1] }}</td>
                            <td class="muted">{{ $o[2] }}</td>
                            <td>{{ $o[3] }}</td>
                            <td>
                                <span class="badge badge-{{ $o[4] }}">
                                    {{ ucfirst($o[4]) }}
                                </span>
                            </td>
                            <td class="muted">{{ $o[5] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const ink = '#101d2d';
        const muted = '#657286';
        const orange = '#ff8a18';
        const orange2 = '#ffad42';
        const line = '#e4e9f0';

        const ordersCtx = document.getElementById('ordersChart');
        if (ordersCtx) {
            new Chart(ordersCtx, {
                type: 'line',
                data: {
                    labels: ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
                    datasets: [{
                        label: 'Orders',
                        data: [320, 410, 380, 520, 610, 670],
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

        const catCtx = document.getElementById('categoryChart');
        if (catCtx) {
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Accessories', 'Pre-owned phones', 'Repairs', 'Training'],
                    datasets: [{
                        data: [42, 28, 18, 12],
                        backgroundColor: [orange, orange2, '#0d2039', '#657286'],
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