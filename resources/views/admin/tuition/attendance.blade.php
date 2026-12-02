@extends('admin.tuition.layout')

@section('title', 'Attendance')
@section('page-title', 'Student Attendance')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1" style="color: #2c3e50;">Student Attendance</h4>
        <p class="text-muted mb-0">Track and manage student attendance</p>
    </div>
    <div>
        <span class="badge" style="background-color: #2c3e50; font-size: 1rem; padding: 10px 20px;">
            <i class="fas fa-check-circle me-2"></i>{{ $presentToday }} Present
        </span>
        <span class="badge" style="background-color: maroon; font-size: 1rem; padding: 10px 20px;">
            <i class="fas fa-times-circle me-2"></i>{{ $absentToday }} Absent
        </span>
    </div>
</div>

<!-- Today's Summary -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px; border-radius: 50%; background-color: #d5f4e6;">
                    <i class="fas fa-check fa-lg" style="color: #2c3e50;"></i>
                </div>
                <h3 class="mb-0" style="color: #2c3e50;">{{ $presentToday }}</h3>
                <small class="text-muted">Present Today</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px; border-radius: 50%; background-color: #fadbd8;">
                    <i class="fas fa-times fa-lg" style="color: #e74c3c;"></i>
                </div>
                <h3 class="mb-0" style="color: #e74c3c;">{{ $absentToday }}</h3>
                <small class="text-muted">Absent Today</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px; border-radius: 50%; background-color: #d6eaf8;">
                    <i class="fas fa-users fa-lg" style="color: #3498db;"></i>
                </div>
                <h3 class="mb-0" style="color: #3498db;">{{ $totalActiveStudents }}</h3>
                <small class="text-muted">Total Active Students</small>
            </div>
        </div>
    </div>
</div>

<!-- Record Attendance Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Record Attendance</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.attendance.record') }}" id="attendanceForm">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Date</label>
                    <input type="date" name="attendance_date" class="form-control" value="{{ $selectedDate }}" max="{{ now()->toDateString() }}">
                </div>
                <div class="col-md-9">
                    <label class="form-label fw-semibold">Quick Actions</label>
                    <div>
                        <button type="button" class="btn btn-success btn-sm me-1" onclick="markAllPresent()">
                            <i class="fas fa-check me-1"></i>Mark All Present
                        </button>
                        <button type="button" class="btn btn-sm" style="background:maroon;color:#fff;" onclick="markAllAbsent()">
                            <i class="fas fa-times me-1"></i>Mark All Absent
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th class="border-0">Student Name</th>
                            <th class="border-0">Class</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        @php
                            $existingAttendance = \App\Models\TuitionAttendance::where('student_id', $student->id)
                                ->where('attendance_date', $selectedDate)
                                ->first();
                            $status = $existingAttendance ? $existingAttendance->status : '';
                            $notes = $existingAttendance ? $existingAttendance->notes : '';
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <!--<div class="rounded-circle d-flex align-items-center justify-content-center me-2" -->
                                    <!--     style="width: 35px; height: 35px; background-color: {{ $student->gender == 'male' ? '#3498db' : '#e74c3c' }}; color: white; font-weight: bold; font-size: 0.8rem;">-->
                                    <!--    {{ strtoupper(substr($student->child_name, 0, 1)) }}-->
                                    <!--</div>-->
                                    <strong style="color: #2c3e50;">{{ $student->child_name }}</strong>
                                </div>
                                <input type="hidden" name="attendance[{{ $loop->index }}][student_id]" value="{{ $student->id }}">
                            </td>
                            <td><span class="badge" style="background-color: #ebedef; color: #2c3e50;">{{ $student->class_level }}</span></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="attendance[{{ $loop->index }}][status]" 
                                           id="present_{{ $student->id }}" value="present" 
                                           {{ $status == 'present' ? 'checked' : '' }} autocomplete="off">
                                    <label class="btn btn-outline-success btn-sm" for="present_{{ $student->id }}">Present</label>
                                    
                                    <input type="radio" class="btn-check" name="attendance[{{ $loop->index }}][status]" 
                                           id="absent_{{ $student->id }}" value="absent" 
                                           {{ $status == 'absent' ? 'checked' : '' }} autocomplete="off">
                                    <label class="btn btn-outline-danger btn-sm" for="absent_{{ $student->id }}">Absent</label>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="attendance[{{ $loop->index }}][notes]" 
                                       class="form-control form-control-sm" 
                                       placeholder="Optional notes..." 
                                       value="{{ $notes }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="text-end">
                <button type="submit" class="btn text-white" style="background-color: #2c3e50;">
                    <i class="fas fa-save me-2"></i>Save Attendance
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Attendance History -->
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 text-white d-flex justify-content-between align-items-center" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Attendance History</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.attendance') }}" class="row g-3 mb-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Filter by Date</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Student</label>
                <select name="student_id" class="form-select">
                    <option value="">All Students</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->child_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                    <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn text-white w-100" style="background-color: #2c3e50;">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="border-0 ps-4">Date</th>
                        <th class="border-0">Student</th>
                        <th class="border-0">Class</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 pe-4">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendanceRecords as $record)
                    <tr>
                        <td class="ps-4">
                            <span class="badge" style="background-color: #ebedef; color: #2c3e50;">
                                {{ \Carbon\Carbon::parse($record->attendance_date)->format('M d, Y') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-2" 
                                     style="width: 30px; height: 30px; background-color: #3498db; color: white; font-weight: bold; font-size: 0.7rem;">
                                    {{ strtoupper(substr($record->student->child_name, 0, 1)) }}
                                </div>
                                <strong style="color: #2c3e50; font-size: 0.9rem;">{{ $record->student->child_name }}</strong>
                            </div>
                        </td>
                        <td>{{ $record->student->class_level }}</td>
                        <td>
                            @if($record->status == 'present')
                            <span class="badge" style="background-color: #27ae60; color: white;">
                                <i class="fas fa-check-circle me-1"></i>Present
                            </span>
                            @else
                            <span class="badge" style="background-color: #e74c3c; color: white;">
                                <i class="fas fa-times-circle me-1"></i>Absent
                            </span>
                            @endif
                        </td>
                        <td class="pe-4">
                            <small class="text-muted">{{ $record->notes ?? '-' }}</small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-clipboard-list mb-2" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mb-0">No attendance records found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($attendanceRecords->hasPages())
    <div class="card-footer bg-white">
        {{ $attendanceRecords->links() }}
    </div>
    @endif
</div>

<script>
function markAllPresent() {
    document.querySelectorAll('input[value="present"]').forEach(function(radio) {
        radio.checked = true;
    });
}

function markAllAbsent() {
    document.querySelectorAll('input[value="absent"]').forEach(function(radio) {
        radio.checked = true;
    });
}
</script>
@endsection