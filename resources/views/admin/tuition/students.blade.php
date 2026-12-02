@extends('admin.tuition.layout')

@section('title', 'Students')
@section('page-title', 'Student Management')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1" style="color: #2c3e50;">Student Management</h4>
        <p class="text-muted mb-0">Manage all enrolled students</p>
    </div>
    <div>
        <span class="badge" style="background-color: #2c3e50; font-size: 1rem; padding: 10px 20px;">
            <i class="fas fa-users me-2"></i>{{ $students->total() }} Students
        </span>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Search & Filter</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.students') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Search</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: #f8f9fa;"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Name, phone, reference..." 
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Payment</label>
                <select name="payment_status" class="form-select">
                    <option value="">All Payments</option>
                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Plan</label>
                <select name="payment_option" class="form-select">
                    <option value="">All Plans</option>
                    <option value="option1" {{ request('payment_option') == 'option1' ? 'selected' : '' }}>Basic (GHS 1,000)</option>
                    <option value="option2" {{ request('payment_option') == 'option2' ? 'selected' : '' }}>Full (GHS 1,500)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Class</label>
                <select name="class_level" class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classLevels as $level)
                    <option value="{{ $level }}" {{ request('class_level') == $level ? 'selected' : '' }}>{{ $level }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn w-100 text-white" style="background-color: #2c3e50;">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 text-white d-flex justify-content-between align-items-center" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>All Students</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <!--<th class="border-0 ps-4">ID</th>-->
                        <th class="border-0">Student Name</th>
                        <th class="border-0">Class</th>
                        <th class="border-0">Parent/Guardian</th>
                        <!--<th class="border-0">Phone</th>-->
                        <th class="border-0">Plan</th>
                        <th class="border-0">Payment</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <!--<td class="ps-4">-->
                        <!--    <span class="text-muted">#{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</span>-->
                        <!--</td>-->
                        <td>
                            <div class="d-flex align-items-center">
                                <!--<div class="rounded-circle d-flex align-items-center justify-content-center me-2" -->
                                <!--     style="width: 40px; height: 40px; background-color: {{ $student->gender == 'male' ? '#3498db' : '#e74c3c' }}; color: white; font-weight: bold;">-->
                                <!--    {{ strtoupper(substr($student->child_name, 0, 1)) }}-->
                                <!--</div>-->
                                <div>
                                    <strong style="color: #2c3e50;">{{ $student->child_name }}</strong>
                                    <br><small class="text-muted">{{ ucfirst($student->gender) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background-color: #ebedef; color: #2c3e50;">
                                {{ $student->class_level }}
                            </span>
                        </td>
                        <td>{{ $student->parent_guardian }}</td>
                        <!--<td>-->
                        <!--    <a href="tel:{{ $student->phone_number }}" class="text-decoration-none" style="color: #2c3e50;">-->
                        <!--        <i class="fas fa-phone me-1 text-muted"></i>{{ $student->phone_number }}-->
                        <!--    </a>-->
                        <!--</td>-->
                        <td>
                            @if($student->payment_option == 'option1')
                            <span class="badge" style="background-color: #1abc9c; color: white;">
                                <i class="fas fa-book me-1"></i>Basic
                            </span>
                            @else
                            <span class="badge" style="background-color: #e74c3c; color: white;">
                                <i class="fas fa-star me-1"></i>Full
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="progress" style="height: 6px; width: 80px; background-color: #ebedef;">
                                @php
                                    $percentage = $student->payment_option == 'option1' 
                                        ? ($student->amount_paid / 1000) * 100 
                                        : ($student->amount_paid / 1500) * 100;
                                    $percentage = min($percentage, 100);
                                @endphp
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ $percentage }}%; background-color: {{ $student->payment_status == 'paid' ? '#27ae60' : ($student->payment_status == 'partial' ? '#f39c12' : '#e74c3c') }};">
                                </div>
                            </div>
                            <small class="text-muted">
                                GHS {{ number_format($student->amount_paid, 0) }} / {{ $student->payment_option == 'option1' ? '1,000' : '1,500' }}
                            </small>
                        </td>
                        <td>
                            @if($student->payment_status == 'paid')
                            <span class="badge" style="background-color: #27ae60; color: white;">Paid</span>
                            @elseif($student->payment_status == 'partial')
                            <span class="badge" style="background-color: #f39c12; color: white;">Partial</span>
                            @else
                            <span class="badge" style="background-color: #e74c3c; color: white;">Pending</span>
                            @endif
                        </td>
                        <td class="pe-4">
                            @if($student->status == 'active')
                            <span class="badge" style="background-color: #27ae60; color: white;">
                                <i class="fas fa-check-circle me-1"></i>Active
                            </span>
                            @elseif($student->status == 'pending')
                            <span class="badge" style="background-color: #f39c12; color: white;">
                                <i class="fas fa-clock me-1"></i>Pending
                            </span>
                            @else
                            <span class="badge" style="background-color: #95a5a6; color: white;">
                                {{ ucfirst($student->status) }}
                            </span>
                            @endif
                        </td>
                        <td class="pe-4">
                            <a href="{{ route('admin.student', $student->id) }}" class="btn btn-sm" 
                               style="background-color: #2c3e50; color: white;" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.delete-student', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                        onclick="return confirm('Are you sure you want to delete this student? This action cannot be undone.')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-user-slash mb-2" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mb-0">No students found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($students->hasPages())
    <div class="card-footer bg-white">
        {{ $students->links() }}
    </div>
    @endif
</div>
@endsection
