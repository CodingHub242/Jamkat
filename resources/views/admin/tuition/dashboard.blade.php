@extends('admin.tuition.layout')

@section('title', 'Dashboard')
@section('page-title', 'Teacher Dashboard')

@section('styles')
<style>
    .chart-container {
        position: relative;
        height: 250px;
    }
</style>
@endsection

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c3e50, #34495e);">
            <div class="card-body text-white py-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-1"><i class="fas fa-chalkboard-teacher me-2"></i>Welcome back, {{Auth::user()->name}}</h2>
                        <p class="mb-0 opacity-75">Here's what's happening with your tuition classes today.</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="d-inline-flex gap-3">
                            <div class="text-center">
                                <div class="h3 mb-0">{{ $totalStudents }}</div>
                                <small>Students</small>
                            </div>
                            <div class="text-center">
                                <div class="h3 mb-0">{{ $activeStudents }}</div>
                                <small>Active</small>
                            </div>
                            <div class="text-center">
                                <div class="h3 mb-0">{{ $pendingPayments }}</div>
                                <small>Pending</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #3498db;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem;">Total Students</p>
                        <h2 class="mb-0 fw-bold" style="color: #2c3e50;">{{ $totalStudents }}</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #ebf5fb;">
                        <i class="fas fa-users" style="color: #3498db;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #27ae60;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem;">Active Students</p>
                        <h2 class="mb-0 fw-bold" style="color: #27ae60;">{{ $activeStudents }}</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #eafaf1;">
                        <i class="fas fa-user-check" style="color: #27ae60;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f39c12;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem;">Pending Payments</p>
                        <h2 class="mb-0 fw-bold" style="color: #f39c12;">{{ $pendingPayments }}</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #fef9e7;">
                        <i class="fas fa-hourglass-half" style="color: #f39c12;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #9b59b6;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem;">Total Revenue</p>
                        <h2 class="mb-0 fw-bold" style="color: #9b59b6;">GHS {{ number_format($totalRevenue, 0) }}</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #f4ecf7;">
                        <i class="fas fa-money-bill-wave" style="color: #9b59b6;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Students by Class Level - Doughnut Chart -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Students by Class Level</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="classLevelChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Status - Pie Chart -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Payment Status</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Plan Distribution - Bar Chart -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Plan Distribution</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="planChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity and Assignments -->
<div class="row">
    <!-- Recent Enrollments -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Recent Enrollments</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Plan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentEnrollments as $student)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.students') }}" class="text-decoration-none fw-semibold" style="color: #2c3e50;">
                                        {{ $student->child_name }}
                                    </a>
                                </td>
                                <td><span class="badge" style="background-color: #ebedef; color: #2c3e50;">{{ $student->class_level }}</span></td>
                                <td>
                                    @if($student->payment_option == 'option1')
                                    <span class="badge" style="background-color: #1abc9c; color: white;">Basic</span>
                                    @else
                                    <span class="badge" style="background-color: #e74c3c; color: white;">Full</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->status == 'active')
                                    <span class="badge" style="background-color: #27ae60; color: white;">Active</span>
                                    @else
                                    <span class="badge" style="background-color: #f39c12; color: white;">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No recent enrollments</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Assignments -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Upcoming Assignments</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingAssignments as $assignment)
                            <tr>
                                <td class="fw-semibold">{{ $assignment->title }}</td>
                                <td><span class="badge" style="background-color: #3498db; color: white;">{{ $assignment->subject }}</span></td>
                                <td>
                                    <span class="{{ $assignment->due_date < now() ? 'text-danger' : 'text-muted' }}">
                                        {{ $assignment->due_date->format('M d, Y') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No upcoming assignments</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('admin.students') }}" class="btn w-100 py-3 border-0 shadow-sm" style="background-color: #3498db; color: white;">
                            <i class="fas fa-users mb-2 d-block" style="font-size: 1.5rem;"></i>
                            <span>All Students</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.pending') }}" class="btn w-100 py-3 border-0 shadow-sm" style="background-color: #f39c12; color: white;">
                            <i class="fas fa-money-bill-wave mb-2 d-block" style="font-size: 1.5rem;"></i>
                            <span>Pending Payments</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.schedules') }}" class="btn w-100 py-3 border-0 shadow-sm" style="background-color: #27ae60; color: white;">
                            <i class="fas fa-calendar mb-2 d-block" style="font-size: 1.5rem;"></i>
                            <span>Schedules</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.assignments') }}" class="btn w-100 py-3 border-0 shadow-sm" style="background-color: #9b59b6; color: white;">
                            <i class="fas fa-file-alt mb-2 d-block" style="font-size: 1.5rem;"></i>
                            <span>Assignments</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Chart.js defaults
    Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
    Chart.defaults.color = '#6c757d';

    // Class Level Distribution - Doughnut Chart
    const classLevelCtx = document.getElementById('classLevelChart').getContext('2d');
    new Chart(classLevelCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($classDistribution->pluck('class_level')) !!},
            datasets: [{
                data: {!! json_encode($classDistribution->pluck('count')) !!},
                backgroundColor: [
                    '#3498db',
                    '#27ae60',
                    '#f39c12',
                    '#e74c3c',
                    '#9b59b6',
                    '#1abc9c',
                    '#34495e',
                    '#e67e22'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        padding: 15,
                        usePointStyle: true
                    }
                }
            }
        }
    });

    // Payment Status - Pie Chart
    const paymentCtx = document.getElementById('paymentChart').getContext('2d');
    new Chart(paymentCtx, {
        type: 'pie',
        data: {
            labels: ['Paid', 'Pending', 'Partial'],
            datasets: [{
                data: [
                    {{ $paidCount }},
                    {{ $pendingCount }},
                    {{ $partialCount }}
                ],
                backgroundColor: ['#27ae60', '#f39c12', '#e74c3c'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        padding: 15,
                        usePointStyle: true
                    }
                }
            }
        }
    });

    // Plan Distribution - Bar Chart
    const planCtx = document.getElementById('planChart').getContext('2d');
    new Chart(planCtx, {
        type: 'bar',
        data: {
            labels: ['Basic Plan', 'Full Plan'],
            datasets: [{
                label: 'Students',
                data: [{{ $option1Count }}, {{ $option2Count }}],
                backgroundColor: ['#1abc9c', '#e74c3c'],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endsection
@endsection
