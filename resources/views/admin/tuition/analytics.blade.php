@extends('admin.tuition.layout')

@section('title', 'Analytics')
@section('page-title', 'Analytics & Reports')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1" style="color: #2c3e50;">Analytics & Reports</h4>
        <p class="text-muted mb-0">Comprehensive insights and performance metrics</p>
    </div>
</div>

<!-- ATTENDANCE TRACKING SECTION -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-user-check me-2"></i>Attendance Tracking</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="text-center p-3 rounded" style="background-color: #e8f8f5;">
                            <div class="h2 mb-1" style="color: #27ae60;">{{ $attendanceRate }}%</div>
                            <small class="text-muted">Attendance Rate (This Month)</small>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <h6 class="mb-3" style="color: #2c3e50;">Attendance Breakdown</h6>
                        @if($attendanceByStatus->count() > 0)
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($attendanceByStatus as $status)
                            <div class="text-center">
                                <div class="h4 mb-1" style="color: {{ $status->status == 'present' ? '#27ae60' : ($status->status == 'absent' ? '#e74c3c' : '#f39c12') }};">
                                    {{ $status->count }}
                                </div>
                                <small class="text-muted text-capitalize">{{ $status->status }}</small>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted">No attendance records yet. Start tracking attendance to see metrics.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PROGRESS REPORTS SECTION -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Progress Reports</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Top Performing Students -->
                    <div class="col-md-6 mb-4">
                        <h6 class="mb-3" style="color: #2c3e50;"><i class="fas fa-trophy me-2" style="color: #f39c12;"></i>Top Performing Students</h6>
                        @if(count($topStudents) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($topStudents as $index => $item)
                            <div class="list-group-item border-0 px-0 d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 35px; height: 35px; background-color: {{ $index == 0 ? '#f39c12' : '#3498db' }}; color: white; font-weight: bold;">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex-grow-1">
                                    <strong style="color: #2c3e50;">{{ $item->student->child_name ?? 'N/A' }}</strong>
                                    <br><small class="text-muted">{{ $item->student->class_level ?? '' }}</small>
                                </div>
                                <div class="text-end">
                                    <strong style="color: #27ae60;">{{ number_format($item->average_score, 1) }}%</strong>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted">No assessment data yet.</p>
                        @endif
                    </div>

                    <!-- Improving Students -->
                    <div class="col-md-6 mb-4">
                        <h6 class="mb-3" style="color: #2c3e50;"><i class="fas fa-arrow-up me-2" style="color: #27ae60;"></i>Students Showing Improvement</h6>
                        @if(count($improvingStudents) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($improvingStudents as $item)
                            <div class="list-group-item border-0 px-0 d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 35px; height: 35px; background-color: #27ae60; color: white;">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <strong style="color: #2c3e50;">{{ $item['student']->child_name }}</strong>
                                    <br><small class="text-muted">{{ $item['student']->class_level }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge" style="background-color: #27ae60; color: white;">+{{ number_format($item['improvement'], 1) }}%</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted">No improving students yet. Students need at least 2 assessments to track progress.</p>
                        @endif
                    </div>
                </div>

                <!-- Score Trend -->
                @if($scoreTrend->count() > 0)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="mb-3" style="color: #2c3e50;"><i class="fas fa-chart-area me-2"></i>Average Score Trend (Last 6 Months)</h6>
                        <div class="d-flex align-items-end gap-2" style="height: 150px;">
                            @foreach($scoreTrend as $index => $item)
                            <div class="text-center flex-fill">
                                <div class="rounded" style="height: {{ ($item->average / 100) * 120 }}px; background: linear-gradient(180deg, #3498db, #2c3e50); min-height: 20px;"></div>
                                <small class="text-muted d-block mt-1">{{ $item->month ? date('M', mktime(0, 0, 0, $item->month, 1)) : '' }}</small>
                                <small class="text-muted">{{ number_format($item->average, 0) }}%</small>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- COMPARATIVE ANALYSIS SECTION -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-balance-scale me-2"></i>Comparative Analysis</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Students by Class -->
                    <div class="col-md-4 mb-4">
                        <h6 class="mb-3" style="color: #2c3e50;"><i class="fas fa-school me-2"></i>Students by Class Level</h6>
                        @if($studentsByClass->count() > 0)
                        @foreach($studentsByClass as $item)
                        <div class="d-flex align-items-center mb-2">
                            <span class="flex-grow-1">{{ $item->class_level }}</span>
                            <div class="progress flex-grow-1 mx-2" style="height: 8px; background-color: #ebedef;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ ($item->count / $studentsByClass->max('count')) * 100 }}%; background-color: #3498db;">
                                </div>
                            </div>
                            <strong>{{ $item->count }}</strong>
                        </div>
                        @endforeach
                        @else
                        <p class="text-muted">No student data yet.</p>
                        @endif
                    </div>

                    <!-- Gender Distribution -->
                    <div class="col-md-4 mb-4">
                        <h6 class="mb-3" style="color: #2c3e50;"><i class="fas fa-users me-2"></i>Gender Distribution</h6>
                        @if($genderDistribution->count() > 0)
                        <div class="d-flex justify-content-around text-center">
                            @foreach($genderDistribution as $item)
                            <div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" 
                                     style="width: 60px; height: 60px; background-color: {{ $item->gender == 'male' ? '#3498db' : '#e74c3c' }}; color: white; font-size: 1.5rem; font-weight: bold;">
                                    {{ $item->count }}
                                </div>
                                <small class="text-muted text-capitalize">{{ $item->gender }}</small>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted">No gender data yet.</p>
                        @endif
                    </div>

                    <!-- Enrollment Trend -->
                    <div class="col-md-4 mb-4">
                        <h6 class="mb-3" style="color: #2c3e50;"><i class="fas fa-user-plus me-2"></i>Enrollment Trend</h6>
                        @if(count($enrollmentTrend) > 0)
                        <div class="d-flex align-items-end gap-1" style="height: 100px;">
                            @foreach($enrollmentTrend as $item)
                            <div class="text-center flex-fill">
                                <div class="rounded" style="height: {{ $item->count * 20 }}px; background-color: #27ae60; min-height: 10px;"></div>
                                <small class="text-muted">{{ $item->count }}</small>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted">No enrollment data yet.</p>
                        @endif
                    </div>
                </div>

                <!-- Subject Performance Comparison -->
                @if($subjectPerformance->count() > 0)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="mb-3" style="color: #2c3e50;"><i class="fas fa-chart-bar me-2"></i>Subject Performance Comparison</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th>Subject</th>
                                        <th>Assessments</th>
                                        <th>Average</th>
                                        <th>Highest</th>
                                        <th>Lowest</th>
                                        <th>Performance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subjectPerformance as $item)
                                    <tr>
                                        <td><strong>{{ $item->subject }}</strong></td>
                                        <td>{{ $item->total_assessments }}</td>
                                        <td><strong>{{ number_format($item->average, 1) }}%</strong></td>
                                        <td>{{ number_format($item->highest, 1) }}%</td>
                                        <td>{{ number_format($item->lowest, 1) }}%</td>
                                        <td>
                                            @if($item->average >= 80)
                                            <span class="badge" style="background-color: #27ae60;">Excellent</span>
                                            @elseif($item->average >= 60)
                                            <span class="badge" style="background-color: #3498db;">Good</span>
                                            @elseif($item->average >= 40)
                                            <span class="badge" style="background-color: #f39c12;">Average</span>
                                            @else
                                            <span class="badge" style="background-color: #e74c3c;">Needs Work</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- EXISTING ANALYTICS -->
<div class="row mb-4">
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Revenue by Plan</h5>
            </div>
            <div class="card-body">
                @if($revenueByOption->count() > 0)
                <div class="table-responsive">
                    <table class="table table-borderless">
                        @foreach($revenueByOption as $item)
                        <tr>
                            <td>
                                @if($item->payment_option == 'option1')
                                <span class="badge" style="background-color: #1abc9c; color: white;">Basic Coverage</span>
                                @else
                                <span class="badge" style="background-color: #e74c3c; color: white;">Full Coverage</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <strong style="color: #27ae60; font-size: 1.2rem;">GHS {{ number_format($item->total, 0) }}</strong>
                            </td>
                        </tr>
                        @endforeach
                        <tr>
                            <td class="border-top pt-3"><strong>Total Revenue</strong></td>
                            <td class="text-end border-top pt-3">
                                <strong style="color: #2c3e50; font-size: 1.3rem;">GHS {{ number_format($revenueByOption->sum('total'), 0) }}</strong>
                            </td>
                        </tr>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-chart-line mb-2" style="font-size: 2rem; color: #ccc;"></i>
                    <p class="mb-0">No revenue data yet</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Students by Status</h5>
            </div>
            <div class="card-body">
                @if($studentsByStatus->count() > 0)
                <div class="d-flex justify-content-around text-center">
                    @foreach($studentsByStatus as $item)
                    <div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" 
                             style="width: 70px; height: 70px; background-color: {{ $item->status == 'active' ? '#27ae60' : ($item->status == 'pending' ? '#f39c12' : '#95a5a6') }}; color: white; font-size: 1.5rem; font-weight: bold;">
                            {{ $item->count }}
                        </div>
                        <small class="text-muted text-capitalize">{{ $item->status }}</small>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-user-slash mb-2" style="font-size: 2rem; color: #ccc;"></i>
                    <p class="mb-0">No student data yet</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Monthly Revenue</h5>
            </div>
            <div class="card-body">
                @if($monthlyRevenue->count() > 0)
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th>Month</th>
                                <th>Year</th>
                                <th class="text-end">Revenue</th>
                                <th>Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyRevenue as $item)
                            <tr>
                                <td><strong>{{ $item->month ? date('F', mktime(0, 0, 0, $item->month, 1)) : 'N/A' }}</strong></td>
                                <td>{{ $item->year }}</td>
                                <td class="text-end">
                                    <strong style="color: #27ae60;">GHS {{ number_format($item->total, 0) }}</strong>
                                </td>
                                <td style="width: 30%;">
                                    <div class="progress" style="height: 10px; border-radius: 5px; background-color: #ebedef;">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: {{ ($item->total / $monthlyRevenue->max('total')) * 100 }}%; 
                                             background-color: #27ae60; border-radius: 5px;">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-chart-line mb-2" style="font-size: 2rem; color: #ccc;"></i>
                    <p class="mb-0">No revenue data available yet</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
