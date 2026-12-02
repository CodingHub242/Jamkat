@extends('admin.tuition.layout')

@section('title', 'Assignments')
@section('page-title', 'Assignment Management')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1" style="color: #2c3e50;">Assignment Management</h4>
        <p class="text-muted mb-0">Create and manage student assignments</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.assignment-submissions') }}" class="btn" style="background-color: #3498db; color: white;">
            <i class="fas fa-list-alt me-2"></i>View Submissions
        </a>
        <span class="badge" style="background-color: #2c3e50; font-size: 1rem; padding: 10px 20px;">
            <i class="fas fa-file-alt me-2"></i>{{ $assignments->count() }} Assignments
        </span>
    </div>
</div>

<!-- Add Assignment -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Create New Assignment</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.create-assignment') }}" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label class="form-label fw-semibold">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Assignment title..." required>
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
                <label class="form-label fw-semibold">Class Level</label>
                <select name="for_class" class="form-select" required>
                    <option value="All">All Classes</option>
                    <optgroup label="Primary">
                        <option value="Primary 1">Primary 1</option>
                        <option value="Primary 2">Primary 2</option>
                        <option value="Primary 3">Primary 3</option>
                        <option value="Primary 4">Primary 4</option>
                        <option value="Primary 5">Primary 5</option>
                        <option value="Primary 6">Primary 6</option>
                    </optgroup>
                    <optgroup label="JHS">
                        <option value="JHS 1">JHS 1</option>
                        <option value="JHS 2">JHS 2</option>
                        <option value="JHS 3">JHS 3</option>
                    </optgroup>
                    <optgroup label="SHS">
                        <option value="SHS 1">SHS 1</option>
                        <option value="SHS 2">SHS 2</option>
                        <option value="SHS 3">SHS 3</option>
                    </optgroup>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Plan</label>
                <select name="tuition_option" class="form-select">
                    <option value="">All Plans</option>
                    <option value="option1">Basic (GHS 1,000)</option>
                    <option value="option2">Full (GHS 1,500)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Due Date</label>
                <input type="date" name="due_date" class="form-control" required>
            </div>
            <div class="col-md-12">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Describe the assignment requirements..."></textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label fw-semibold">Attachment (Optional)</label>
                <input type="file" name="file" class="form-control">
            </div>
            <div class="col-12">
                <button type="submit" class="btn text-white" style="background-color: #2c3e50;">
                    <i class="fas fa-plus me-2"></i>Create Assignment
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Assignments List -->
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 text-white d-flex justify-content-between align-items-center" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>All Assignments</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="border-0 ps-4">Title</th>
                        <th class="border-0">Subject</th>
                        <th class="border-0">Class</th>
                        <th class="border-0">Plan</th>
                        <th class="border-0">Due Date</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $assignment)
                    <tr>
                        <td class="ps-4">
                            <strong style="color: #2c3e50;">{{ $assignment->title }}</strong>
                            @if($assignment->file_path)
                            <a style="color:orangered;" href="{{ asset('storage/' . $assignment->file_path) }}" target="_blank" class="text-decoration-none" title="View/Download Attachment">
                                <i class="fas fa-paperclip text-primary ms-1" style="color:orange !important;"></i>
                            </a>
                            @endif
                            @if($assignment->description)
                            <br><small class="text-muted">{{ Str::limit($assignment->description, 50) }}</small>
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
                            <span class="badge" style="background-color: {{ $subjectColors[$assignment->subject] ?? '#2c3e50' }}; color: white;">
                                <i class="fas fa-book me-1"></i>{{ $assignment->subject }}
                            </span>
                        </td>
                        <td>
                            <span class="badge" style="background-color: #ebedef; color: #2c3e50;">
                                <i class="fas fa-school me-1"></i>{{ $assignment->for_class }}
                            </span>
                        </td>
                        <td>
                            @if($assignment->tuition_option == 'option1')
                            <span class="badge" style="background-color: #1abc9c; color: white;">Basic</span>
                            @elseif($assignment->tuition_option == 'option2')
                            <span class="badge" style="background-color: #e74c3c; color: white;">Full</span>
                            @else
                            <span class="badge" style="background-color: #2c3e50; color: white;">All</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $daysRemaining = round(now()->diffInDays($assignment->due_date, false));
                            @endphp
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-alt me-2 text-muted"></i>
                                <span class="{{ $assignment->due_date < now() ? 'text-danger fw-bold' : ($daysRemaining <= 3 ? 'text-warning' : 'text-muted') }}">
                                    {{ $assignment->due_date->format('M d, Y') }}
                                </span>
                            </div>
                            @if($assignment->due_date >= now())
                            <small class="text-muted">{{ $daysRemaining }} day(s) left</small>
                            @endif
                        </td>
                        <td>
                            @if($assignment->due_date < now())
                            <span class="badge" style="background-color: #e74c3c; color: white;">
                                <i class="fas fa-exclamation-circle me-1"></i>Overdue
                            </span>
                            @elseif($assignment->is_active)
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
                            <button style="color: orange;border:1px solid orange;" class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#editAssignmentModal{{ $assignment->id }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="viewSubmissions({{ $assignment->id }}, '{{ $assignment->title }}')">
                                <i class="fas fa-eye"></i> Submissions
                            </button>
                            <form method="POST" action="{{ route('admin.delete-assignment', $assignment->id) }}" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" 
                                        style="background-color: #e74c3c; color: white;"
                                        onclick="return confirm('Are you sure you want to delete this assignment?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-file-excel mb-2" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mb-0">No assignments found</p>
                                <small class="text-muted">Create your first assignment above</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(isset($assignments) && $assignments->hasPages())
    <div class="card-footer bg-white">
        {{ $assignments->links() }}
    </div>
    @endif
</div>

<!-- Edit Assignment Modals -->
@foreach($assignments as $assignment)
<div class="modal fade" id="editAssignmentModal{{ $assignment->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Assignment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.update-assignment', $assignment->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $assignment->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <select name="subject" class="form-select" required>
                            <option value="English Language" {{ $assignment->subject == 'English Language' ? 'selected' : '' }}>English Language</option>
                            <option value="Science" {{ $assignment->subject == 'Science' ? 'selected' : '' }}>Science</option>
                            <option value="Mathematics" {{ $assignment->subject == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                            <option value="Social Studies" {{ $assignment->subject == 'Social Studies' ? 'selected' : '' }}>Social Studies</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Class Level</label>
                        <select name="for_class" class="form-select" required>
                            <option value="All" {{ $assignment->for_class == 'All' ? 'selected' : '' }}>All Classes</option>
                            <option value="Primary 1" {{ $assignment->for_class == 'Primary 1' ? 'selected' : '' }}>Primary 1</option>
                            <option value="Primary 2" {{ $assignment->for_class == 'Primary 2' ? 'selected' : '' }}>Primary 2</option>
                            <option value="Primary 3" {{ $assignment->for_class == 'Primary 3' ? 'selected' : '' }}>Primary 3</option>
                            <option value="Primary 4" {{ $assignment->for_class == 'Primary 4' ? 'selected' : '' }}>Primary 4</option>
                            <option value="Primary 5" {{ $assignment->for_class == 'Primary 5' ? 'selected' : '' }}>Primary 5</option>
                            <option value="Primary 6" {{ $assignment->for_class == 'Primary 6' ? 'selected' : '' }}>Primary 6</option>
                            <option value="JHS 1" {{ $assignment->for_class == 'JHS 1' ? 'selected' : '' }}>JHS 1</option>
                            <option value="JHS 2" {{ $assignment->for_class == 'JHS 2' ? 'selected' : '' }}>JHS 2</option>
                            <option value="JHS 3" {{ $assignment->for_class == 'JHS 3' ? 'selected' : '' }}>JHS 3</option>
                            <option value="SHS 1" {{ $assignment->for_class == 'SHS 1' ? 'selected' : '' }}>SHS 1</option>
                            <option value="SHS 2" {{ $assignment->for_class == 'SHS 2' ? 'selected' : '' }}>SHS 2</option>
                            <option value="SHS 3" {{ $assignment->for_class == 'SHS 3' ? 'selected' : '' }}>SHS 3</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Plan</label>
                        <select name="tuition_option" class="form-select">
                            <option value="" {{ $assignment->tuition_option == '' ? 'selected' : '' }}>All Plans</option>
                            <option value="option1" {{ $assignment->tuition_option == 'option1' ? 'selected' : '' }}>Basic (GHS 1,000)</option>
                            <option value="option2" {{ $assignment->tuition_option == 'option2' ? 'selected' : '' }}>Full (GHS 1,500)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control" value="{{ $assignment->due_date->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2">{{ $assignment->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attachment (leave empty to keep current)</label>
                        <input type="file" name="file" class="form-control">
                        @if($assignment->file_path)
                            <small class="text-muted">Current: {{ basename($assignment->file_path) }}</small>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $assignment->is_active ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$assignment->is_active ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Assignment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
