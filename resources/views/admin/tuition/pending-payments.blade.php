@extends('admin.tuition.layout')

@section('title', 'Pending Payments')
@section('page-title', 'Pending Payments Management')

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
    
    .page-header {
        background: linear-gradient(135deg, var(--primary-color), #34495e);
        border-radius: 15px;
        padding: 25px;
        color: white;
    }
    
    .stat-badge {
        background: linear-gradient(135deg, var(--warning-color), #f1c40f);
        padding: 12px 25px;
        border-radius: 30px;
        font-size: 1rem;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
    }
    
    .payment-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    
    .payment-card .card-header {
        background: linear-gradient(135deg, var(--primary-color), #34495e);
        border: none;
        padding: 15px 20px;
    }
    
    .payment-card .card-header h5 {
        margin: 0;
        font-weight: 600;
    }
    
    .table-payments {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table-payments thead th {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: none;
        padding: 15px;
        font-weight: 600;
        color: var(--primary-color);
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }
    
    .table-payments tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .table-payments tbody tr:hover {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        transform: scale(1.01);
    }
    
    .table-payments td {
        padding: 15px;
        vertical-align: middle;
        border: none;
    }
    
    .student-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--secondary-color), #2980b9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: 0 2px 10px rgba(52, 152, 219, 0.3);
    }
    
    .student-info strong {
        color: var(--primary-color);
        font-size: 0.95rem;
    }
    
    .student-info .text-muted {
        font-size: 0.8rem;
    }
    
    .phone-link {
        color: var(--secondary-color);
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .phone-link:hover {
        color: var(--primary-color);
        transform: translateX(3px);
    }
    
    .badge-plan {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .badge-basic {
        background: linear-gradient(135deg, #1abc9c, #48c9b0);
        color: white;
    }
    
    .badge-full {
        background: linear-gradient(135deg, var(--purple-color), #bb8fce);
        color: white;
    }
    
    .amount-expected {
        font-weight: 700;
        color: var(--primary-color);
    }
    
    .amount-paid {
        font-weight: 600;
    }
    
    .amount-balance {
        font-weight: 700;
    }
    
    .amount-balance.positive {
        color: var(--danger-color);
    }
    
    .amount-balance.negative {
        color: var(--success-color);
    }
    
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .badge-partial {
        background: linear-gradient(135deg, var(--warning-color), #f1c40f);
        color: white;
    }
    
    .badge-pending {
        background: linear-gradient(135deg, #95a5a6, #bdc3c7);
        color: white;
    }
    
    .reference-code {
        background: #f8f9fa;
        padding: 4px 8px;
        border-radius: 4px;
        font-family: monospace;
        font-size: 0.85rem;
        color: var(--primary-color);
    }
    
    .btn-view {
        padding: 8px 15px;
        border-radius: 25px;
        background: linear-gradient(135deg, var(--primary-color), #34495e);
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(44, 62, 80, 0.3);
        color: white;
    }
    
    .empty-state {
        padding: 60px;
        text-align: center;
    }
    
    .empty-state i {
        font-size: 4rem;
        background: linear-gradient(135deg, var(--success-color), #2ecc71);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
    }
    
    .empty-state p {
        font-size: 1.2rem;
        color: var(--primary-color);
        font-weight: 600;
    }
    
    .empty-state small {
        color: #6c757d;
    }
    
    .instructions-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .instructions-card .card-header {
        background: linear-gradient(135deg, var(--info-color), #1abc9c);
        border: none;
        padding: 15px 20px;
        border-radius: 15px 15px 0 0;
    }
    
    .instructions-card .card-header h5 {
        margin: 0;
        font-weight: 600;
    }
    
    .instruction-item {
        padding: 15px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        margin-bottom: 15px;
    }
    
    .instruction-item:last-child {
        margin-bottom: 0;
    }
    
    .instruction-item h6 {
        color: var(--primary-color);
        margin-bottom: 8px;
        font-weight: 600;
    }
    
    .instruction-item p {
        color: #6c757d;
        margin: 0;
        font-size: 0.9rem;
    }
    
    .instruction-item strong {
        color: var(--primary-color);
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1"><i class="fas fa-hourglass-half me-2"></i>Pending Payments</h4>
        <p class="mb-0 opacity-75">Track and manage student payments</p>
    </div>
    <div class="stat-badge">
        <i class="fas fa-clock me-2"></i>{{ $pendingStudents->total() }} Pending
    </div>
</div>

<!-- Pending Payments Table -->
<div class="payment-card mb-4">
    <div class="card-header text-white">
        <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Pending Payments List</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-payments mb-0">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Phone</th>
                        <th>Plan</th>
                        <th class="text-end">Expected</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Balance</th>
                        <th>Status</th>
                        <th>Reference</th>
                        <th class="text-center">Actions</th>
                        <th>Notify</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingStudents as $student)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <!--<div class="student-avatar me-3">-->
                                <!--    {{ strtoupper(substr($student->child_name, 0, 1)) }}-->
                                <!--</div>-->
                                <div class="student-info">
                                    <strong>{{ $student->child_name }}</strong>
                                    <br><small class="text-muted">{{ $student->class_level }}</small>
                                </div>
                            </div>
                        </td>
                        {{--<td>
                            <span class="fw-semibold">{{ $student->parent_guardian }}</span>
                        </td>--}}
                        <td>
                            <a href="tel:{{ $student->phone_number }}" class="phone-link">
                                <i class="fas fa-phone"></i> {{ $student->phone_number }}
                            </a>
                        </td>
                        <td>
                            @if($student->payment_option == 'option1')
                            <span class="badge-plan badge-basic">
                                <i class="fas fa-book me-1"></i>Basic
                            </span>
                            @else
                            <span class="badge-plan badge-full">
                                <i class="fas fa-star me-1"></i>Full
                            </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <span class="amount-expected">GHS {{ number_format($student->payment_option == 'option1' ? 1000 : 1500, 0) }}</span>
                        </td>
                        <td class="text-end">
                            <span class="amount-paid text-success">GHS {{ number_format($student->amount_paid, 0) }}</span>
                        </td>
                        <td class="text-end">
                            @php
                                $balance = ($student->payment_option == 'option1' ? 1000 : 1500) - $student->amount_paid;
                                $balanceClass = $balance > 0 ? 'positive' : 'negative';
                            @endphp
                            <span class="amount-balance {{ $balanceClass }}">
                                GHS {{ number_format($balance, 0) }}
                            </span>
                        </td>
                        <td>
                            @if($student->payment_status == 'partial')
                            <span class="badge-status badge-partial">
                                <i class="fas fa-exclamation-circle me-1"></i>Partial
                            </span>
                            @else
                            <span class="badge-status badge-pending">
                                <i class="fas fa-clock me-1"></i>Pending
                            </span>
                            @endif
                        </td>
                        <td>
                            <span class="reference-code">{{ $student->payment_reference ?? 'N/A' }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.student', $student->id) }}" class="btn-view">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                        @if($student->payment_status!='paid')
                        <td class="text-center">
                            <a href="{{ route('notify.student', $student->id) }}" class="btn-view">
                                <i class="fas fa-sms"></i> Notify
                            </a>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <i class="fas fa-check-circle"></i>
                                <p>All payments are up to date!</p>
                                <small>No pending payments at the moment</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pendingStudents->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $pendingStudents->links() }}
    </div>
    @endif
</div>

<!-- Payment Instructions -->
<div class="instructions-card">
    <div class="card-header text-white">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Payment Instructions</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="instruction-item">
                    <h6><i class="fas fa-mobile-alt me-2 text-success"></i>Mobile Money</h6>
                    <p>Students should send payments to <strong>0543049600</strong> with their payment reference as the message.</p>
                </div>
            </div>
            <!--<div class="col-md-6">-->
            <!--    <div class="instruction-item">-->
            <!--        <h6><i class="fas fa-university me-2 text-info"></i>Bank Transfer</h6>-->
            <!--        <p>Bank: Ghana Commercial Bank<br>Account: 1234567890<br>Account Name: Focus Home Based Tuition</p>-->
            <!--    </div>-->
            <!--</div>-->
        </div>
    </div>
</div>
@endsection
