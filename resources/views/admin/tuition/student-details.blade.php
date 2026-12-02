@extends('admin.tuition.layout')

@section('title', 'Student Details')
@section('page-title', 'Student: ' . $student->child_name)

@section('styles')
<style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --success-color: #27ae60;
        --warning-color: #f39c12;
        --danger-color: #e74c3c;
        --info-color: #16a085;
        --purple-color: #9b59b6;
    }
    
    .student-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: white;
        margin: 0 auto 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .info-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }
    
    .info-card .card-header {
        padding: 15px 20px;
        border: none;
    }
    
    .info-card .card-header h5 {
        margin: 0;
        font-weight: 600;
    }
    
    .info-item {
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1rem;
    }
    
    .info-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 2px;
    }
    
    .info-value {
        font-weight: 600;
        color: var(--primary-color);
    }
    
    .status-badge {
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .status-active { background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; }
    .status-pending { background: linear-gradient(135deg, #f39c12, #f1c40f); color: white; }
    .status-approved { background: linear-gradient(135deg, #3498db, #5dade2); color: white; }
    .status-suspended { background: linear-gradient(135deg, #e74c3c, #ec7063); color: white; }
    .status-completed { background: linear-gradient(135deg, #9b59b6, #bb8fce); color: white; }
    
    .payment-badge {
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .payment-paid { background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; }
    .payment-partial { background: linear-gradient(135deg, #f39c12, #f1c40f); color: white; }
    .payment-pending { background: linear-gradient(135deg, #95a5a6, #bdc3c7); color: white; }
    .payment-failed { background: linear-gradient(135deg, #e74c3c, #ec7063); color: white; }
    
    .action-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .action-card .card-header {
        background: linear-gradient(135deg, var(--primary-color), #34495e);
        color: white;
        border: none;
        padding: 15px 20px;
        border-radius: 15px 15px 0 0;
    }
    
    .action-card .card-header h5 {
        margin: 0;
        font-weight: 600;
    }
    
    .subject-tag {
        display: inline-block;
        padding: 5px 12px;
        margin: 3px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        background: linear-gradient(135deg, #e8f4fd, #d4ecf9);
        color: var(--secondary-color);
        border: 1px solid #b8d9f5;
    }
    
    .schedule-row {
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        transition: all 0.2s ease;
    }
    
    .schedule-row:hover {
        background: linear-gradient(135deg, #e8f4fd, #d4ecf9);
        transform: scale(1.01);
    }
    
    .schedule-day {
        font-weight: 700;
        color: var(--secondary-color);
    }
    
    .schedule-time {
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    .table-custom {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table-custom thead th {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: none;
        padding: 12px 15px;
        font-weight: 600;
        color: var(--primary-color);
    }
    
    .table-custom tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-custom tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .table-custom td {
        padding: 12px 15px;
        vertical-align: middle;
        border-color: #f0f0f0;
    }
    
    .assignment-overdue {
        background: linear-gradient(135deg, #fdeaec, #f5b7b1);
        color: #c0392b;
    }
    
    .assignment-active {
        background: linear-gradient(135deg, #d5f4e6, #a9dfbf);
        color: #27ae60;
    }
    
    .score-excellent {
        color: var(--success-color);
        font-weight: 700;
    }
    
    .score-good {
        color: var(--secondary-color);
        font-weight: 600;
    }
    
    .score-average {
        color: var(--warning-color);
        font-weight: 600;
    }
    
    .score-poor {
        color: var(--danger-color);
        font-weight: 600;
    }
    
    .btn-action {
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .back-btn {
        padding: 10px 25px;
        border-radius: 25px;
        background: linear-gradient(135deg, #6c757d, #95a5a6);
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .back-btn:hover {
        transform: translateX(-5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        color: white;
    }
    
    .empty-state {
        padding: 40px;
        text-align: center;
    }
    
    .empty-state i {
        font-size: 3rem;
        color: #dee2e6;
        margin-bottom: 15px;
    }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--secondary-color);
    }
    
    .gradient-header {
        background: linear-gradient(135deg, var(--primary-color), #34495e);
    }
    
    .gradient-info {
        background: linear-gradient(135deg, #16a085, #1abc9c);
    }
    
    .gradient-success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
    }
    
    .gradient-warning {
        background: linear-gradient(135deg, #f39c12, #f1c40f);
    }
    
    .gradient-purple {
        background: linear-gradient(135deg, #9b59b6, #bb8fce);
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: var(--primary-color);">
            <i class="fas fa-user-graduate me-2"></i>Student Profile
        </h2>
        <p class="text-muted mb-0">View and manage student enrollment details</p>
    </div>
    <a href="{{ route('admin.students') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Students
    </a>
</div>

<div class="row">
    <!-- Left Column - Student Info Cards -->
    <div class="col-lg-4 mb-4">
        <!-- Student Profile Card -->
        <div class="info-card mb-4">
            <div class="card-header gradient-header text-white text-center py-4">
                <div class="student-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h4 class="mb-1">{{ $student->child_name }}</h4>
                <span class="status-badge status-{{ $student->status }}">
                    {{ ucfirst($student->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #e8f4fd, #b8d9f5); color: var(--secondary-color);">
                        <i class="fas fa-birthday-cake"></i>
                    </div>
                    <div>
                        <div class="info-label">Date of Birth</div>
                        <div class="info-value">{{ $student->date_of_birth->format('M d, Y') }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #fdeaec, #f5b7b1); color: var(--danger-color);">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div>
                        <div class="info-label">Age</div>
                        <div class="info-value">{{ $student->age ?? 'N/A' }} years</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #d5f4e6, #a9dfbf); color: var(--success-color);">
                        <i class="fas fa-{{ $student->gender === 'male' ? 'mars' : 'venus' }}"></i>
                    </div>
                    <div>
                        <div class="info-label">Gender</div>
                        <div class="info-value">{{ ucfirst($student->gender) }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #e8daef, #d2b4de); color: var(--purple-color);">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="info-label">Class Level</div>
                        <div class="info-value">{{ $student->class_level }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #fdebd0, #fad7a0); color: var(--warning-color);">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <div class="info-label">Enrolled Subjects</div>
                        <div class="info-value">
                            @php $subjects = json_decode($student->subjects); @endphp
                            @if(is_array($subjects))
                                @foreach($subjects as $subject)
                                    <span class="subject-tag">{{ $subject }}</span>
                                @endforeach
                            @else
                                {{ $student->subjects }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Parent/Guardian Card -->
        <div class="info-card mb-4">
            <div class="card-header gradient-info text-white" style="background:linear-gradient(135deg, var(--primary-color), #34495e);color:white;">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Parent/Guardian</h5>
            </div>
            <div class="card-body">
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #d4efdf, #a9dfbf); color: var(--success-color);">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="info-label">Name</div>
                        <div class="info-value">{{ $student->parent_guardian }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #d6eaf8, #aed6f1); color: var(--secondary-color);">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <div class="info-label">Phone</div>
                        <div class="info-value">
                            <a href="tel:{{ $student->phone_number }}" class="text-decoration-none">
                                {{ $student->phone_number }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #fadbd8, #f5b7b1); color: var(--danger-color);">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div class="info-label">Location</div>
                        <div class="info-value">{{ $student->location }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Card -->
        <div class="info-card">
            <div class="card-header gradient-success text-white" style="background:linear-gradient(135deg, var(--primary-color), #34495e);color:white;">
                <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Details</h5>
            </div>
            <div class="card-body">
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #ebdef0, #c39bd3); color: var(--purple-color);">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div>
                        <div class="info-label">Plan</div>
                        <div class="info-value">
                            @if($student->payment_option == 'option1')
                                <span class="payment-badge payment-partial">Basic (GHS 1,000)</span>
                            @else
                                <span class="payment-badge payment-paid">Full (GHS 1,500)</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #d5f4e6, #a9dfbf); color: var(--success-color);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <div class="info-label">Amount Paid</div>
                        <div class="info-value">GHS {{ number_format($student->amount_paid, 2) }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #fadbd8, #f5b7b1); color: var(--danger-color);">
                        <i class="fas fa-{{ $student->payment_status == 'paid' ? 'check-circle' : ($student->payment_status == 'partial' ? 'clock' : 'times-circle') }}"></i>
                    </div>
                    <div>
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="payment-badge payment-{{ $student->payment_status }}">
                                {{ ucfirst($student->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #e8f4fd, #b8d9f5); color: var(--secondary-color);">
                        <i class="fas fa-hashtag"></i>
                    </div>
                    <div>
                        <div class="info-label">Reference</div>
                        <div class="info-value">
                            <code style="background: #f8f9fa; padding: 3px 8px; border-radius: 4px;">
                                {{ $student->payment_reference }}
                            </code>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: linear-gradient(135deg, #e8daef, #d2b4de); color: var(--purple-color);">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <div>
                        <div class="info-label">Enrolled On</div>
                        <div class="info-value">{{ $student->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Actions & Details -->
    <div class="col-lg-8">
        <!-- Update Status -->
        <div class="action-card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Update Student Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.update-status', $student->id) }}">
                    @csrf
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ $student->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $student->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="suspended" {{ $student->status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                <option value="completed" {{ $student->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Notes</label>
                            <input type="text" name="notes" class="form-control" value="{{ $student->notes }}" placeholder="Add notes...">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" style="border:linear-gradient(135deg, var(--primary-color), var(--secondary-color));color:white;background:linear-gradient(135deg, var(--primary-color), var(--secondary-color))" class="btn btn-primary btn-action w-100">
                                <i class="fas fa-save me-1"></i> Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Update Payment -->
        <div class="action-card mb-4">
            <div class="card-header gradient-success">
                <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Update Payment</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.update-payment', $student->id) }}">
                    @csrf
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Amount Paid (GHS)</label>
                            <input type="number" name="amount_paid" class="form-control" step="0.01" 
                                   value="{{ $student->amount_paid }}" placeholder="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <option value="pending" {{ $student->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="partial" {{ $student->payment_status == 'partial' ? 'selected' : '' }}>Partial</option>
                                <option value="paid" {{ $student->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="failed" {{ $student->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-success btn-action w-100">
                                <i class="fas fa-check me-1"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!--Thank Parent After Payment-->
         <div class="action-card mb-4">
            <div class="card-header gradient-success">
                <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Payment Received Notice</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('thank.payment', $student->id) }}">
                    @csrf
                    <div class="row align-items-end">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Message </label>
                            <textarea type="text" name="msg" class="form-control" placeholder="Enter message here"></textarea>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-success btn-action w-100">
                                <i class="fas fa-check me-1"></i> Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Class Schedule -->
        <div class="action-card mb-4">
            <div class="card-header gradient-warning">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Class Schedule</h5>
            </div>
            <div class="card-body">
                @if($schedules->count() > 0)
                    <div class="row">
                        @foreach($schedules as $schedule)
                        <div class="col-md-6 mb-3">
                            <div class="schedule-row">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="schedule-day">{{ $schedule->day_of_week }}</span>
                                    <span class="badge" style="background: linear-gradient(135deg, var(--secondary-color), #2980b9); color: white;">
                                        {{ $schedule->subject }}
                                    </span>
                                </div>
                                <div class="schedule-time mt-2">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ date('h:i A', strtotime($schedule->start_time)) }} - {{ date('h:i A', strtotime($schedule->end_time)) }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <p class="text-muted mb-0">No schedule available</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Assignments -->
        <div class="action-card mb-4">
            <div class="card-header gradient-purple">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Assignments</h5>
            </div>
            <div class="card-body p-0">
                @if($assignments->count() > 0)
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assignments as $assignment)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $assignment->title }}</span>
                                </td>
                                <td>
                                    <span class="subject-tag">{{ $assignment->subject }}</span>
                                </td>
                                <td>{{ $assignment->due_date->format('M d, Y') }}</td>
                                <td>
                                    @if($assignment->isOverdue())
                                    <span class="badge assignment-overdue">Overdue</span>
                                    @else
                                    <span class="badge assignment-active">Active</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fas fa-file-excel"></i>
                        <p class="text-muted mb-0">No assignments yet</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Assessments -->
        <div class="action-card">
            <div class="card-header gradient-info">
                <h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Assessment History</h5>
            </div>
            <div class="card-body p-0">
                @if($student->assessments->count() > 0)
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>Score</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->assessments as $assessment)
                            <tr>
                                <td>
                                    <span class="subject-tag">{{ $assessment->subject }}</span>
                                </td>
                                <td>{{ $assessment->month }}</td>
                                <td>{{ $assessment->year }}</td>
                                <td>
                                    @if($assessment->score)
                                        @php 
                                            $scoreClass = $assessment->score >= 80 ? 'score-excellent' : ($assessment->score >= 60 ? 'score-good' : ($assessment->score >= 40 ? 'score-average' : 'score-poor'));
                                        @endphp
                                        <span class="{{ $scoreClass }}">{{ $assessment->score }}%</span>
                                    @else
                                        <span class="text-muted">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $assessment->comments ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <p class="text-muted mb-0">No assessments yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
