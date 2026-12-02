@extends('admin.tuition.layout')

@section('title', 'Schedules')
@section('page-title', 'Class Schedules')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1" style="color: #2c3e50;">Class Schedules</h4>
        <p class="text-muted mb-0">Manage class timings and sessions</p>
    </div>
    <div>
        <span class="badge" style="background-color: #2c3e50; font-size: 1rem; padding: 10px 20px;">
            <i class="fas fa-calendar me-2"></i>{{ $schedules->count() }} Sessions
        </span>
    </div>
</div>

<!-- Add Schedule -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Schedule</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.create-schedule') }}" class="row g-3">
            @csrf
            <div class="col-md-2">
                <label class="form-label fw-semibold">Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g., English Lesson" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Subject</label>
                <select name="subject" class="form-select" required>
                    <option value="English Language">English Language</option>
                    <option value="Science">Science</option>
                    <option value="Mathematics">Mathematics</option>
                    <option value="Social Studies">Social Studies</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Day</label>
                <select name="day_of_week" class="form-select" required>
                    <option value="Saturday">Saturday</option>
                    <option value="Sunday">Sunday</option>
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Start Time</label>
                <input type="time" name="start_time" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">End Time</label>
                <input type="time" name="end_time" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Plan</label>
                <select name="tuition_option" class="form-select" required>
                    <option value="option1">Basic (GHS 1,000)</option>
                    <option value="option2">Full (GHS 8,000)</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Description (Optional)</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Add any notes about this session..."></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn text-white" style="background-color: #2c3e50;">
                    <i class="fas fa-plus me-2"></i>Add Schedule
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Schedules List -->
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 text-white d-flex justify-content-between align-items-center" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>All Schedules</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="border-0 ps-4">Title</th>
                        <th class="border-0">Subject</th>
                        <th class="border-0">Day</th>
                        <th class="border-0">Time</th>
                        <th class="border-0">Plan</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $schedule)
                    <tr>
                        <td class="ps-4">
                            <strong style="color: #2c3e50;">{{ $schedule->title }}</strong>
                            @if($schedule->description)
                            <br><small class="text-muted">{{ $schedule->description }}</small>
                            @endif
                        </td>
                        <td>
                            @php
                                $subjectColors = [
                                    'English Language' => '#3498db',
                                    'Science' => '#27ae60',
                                    'Mathematics' => '#9b59b6',
                                    'Social Studies' => '#f39c12'
                                ];
                            @endphp
                            <span class="badge" style="background-color: {{ $subjectColors[$schedule->subject] ?? '#2c3e50' }}; color: white;">
                                <i class="fas fa-book me-1"></i>{{ $schedule->subject }}
                            </span>
                        </td>
                        <td>
                            <span class="badge" style="background-color: #ebedef; color: #2c3e50;">
                                <i class="fas fa-calendar-day me-1"></i>{{ $schedule->day_of_week }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clock text-muted me-2"></i>
                                <strong>{{ date('h:i A', strtotime($schedule->start_time)) }}</strong>
                                <span class="mx-2">-</span>
                                <strong>{{ date('h:i A', strtotime($schedule->end_time)) }}</strong>
                            </div>
                        </td>
                        <td>
                            @if($schedule->tuition_option == 'option1')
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
                            @if($schedule->is_active)
                            <span class="badge" style="background-color: #27ae60; color: white;">
                                <i class="fas fa-check-circle me-1"></i>Active
                            </span>
                            @else
                            <span class="badge" style="background-color: #95a5a6; color: white;">
                                <i class="fas fa-times-circle me-1"></i>Inactive
                            </span>
                            @endif
                        </td>
                        <td class="pe-4">
                            <form method="POST" action="{{ route('admin.delete-schedule', $schedule->id) }}" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" 
                                        style="background-color: #e74c3c; color: white;"
                                        onclick="return confirm('Are you sure you want to delete this schedule?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-calendar-times mb-2" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mb-0">No schedules found</p>
                                <small class="text-muted">Create your first schedule above</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
