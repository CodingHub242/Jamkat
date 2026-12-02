@extends('admin.tuition.layout')

@section('title', 'Assignment Submissions')
@section('page-title', 'Assignment Submissions')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1" style="color: #2c3e50;">Assignment Submissions</h4>
        <p class="text-muted mb-0">Review and grade student submissions</p>
    </div>
    <div>
        <a href="{{ route('admin.assignments') }}" class="btn" style="background-color: #2c3e50; color: white;">
            <i class="fas fa-arrow-left me-2"></i>Back to Assignments
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.assignment-submissions') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Filter by Assignment</label>
                <select name="assignment_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Assignments</option>
                    @foreach($assignments as $assignment)
                    <option value="{{ $assignment->id }}" {{ $assignmentId == $assignment->id ? 'selected' : '' }}>
                        {{ $assignment->title }} ({{ $assignment->subject }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Filter by Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="graded" {{ request('status') == 'graded' ? 'selected' : '' }}>Graded</option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Submissions List -->
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 text-white d-flex justify-content-between align-items-center" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Student Submissions</h5>
        <span class="badge bg-light text-dark">{{ $submissions->count() }} submissions</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="border-0 ps-4">Student</th>
                        <th class="border-0">Assignment</th>
                        <th class="border-0">Subject</th>
                        <th class="border-0">Submitted</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Score</th>
                        <th class="border-0 pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                    <tr>
                        <td class="ps-4">
                            <strong>{{ $submission->student->child_name }}</strong>
                            <br><small class="text-muted">{{ $submission->student->class_level }}</small>
                        </td>
                        <td>{{ $submission->assignment->title }}</td>
                        <td>
                            <span class="badge" style="background-color: #3498db; color: white;">
                                {{ $submission->assignment->subject }}
                            </span>
                        </td>
                        <td>
                            {{ $submission->submitted_at->format('M d, Y h:i A') }}
                        </td>
                        <td>
                            @if($submission->status == 'submitted')
                            <span class="badge" style="background-color: #f39c12; color: white;">Pending</span>
                            @elseif($submission->status == 'graded')
                            <span class="badge" style="background-color: #27ae60; color: white;">Graded</span>
                            @elseif($submission->status == 'returned')
                            <span class="badge" style="background-color: #3498db; color: white;">Returned</span>
                            @endif
                        </td>
                        <td>
                            @if($submission->score !== null)
                            <strong>{{ $submission->score }}/100</strong>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="pe-4">
                            <button class="btn btn-sm btn-outline-primary" onclick="viewSubmission({{ $submission->id }})">
                                <i class="fas fa-eye"></i> View
                            </button>
                            @if($submission->status == 'submitted')
                            <button class="btn btn-sm btn-outline-success" onclick="gradeSubmission({{ $submission->id }})">
                                <i class="fas fa-check"></i> Grade
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-inbox mb-2" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mb-0">No submissions found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($submissions->hasPages())
    <div class="card-footer bg-white">
        {{ $submissions->links() }}
    </div>
    @endif
</div>

<!-- View Submission Modal -->
<div class="modal fade" id="viewSubmissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #2c3e50, #3498db); color: white;">
                <h5 class="modal-title"><i class="fas fa-eye me-2"></i>View Submission</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="submissionContent">
                    <!-- Content loaded via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Grade Submission Modal -->
<div class="modal fade" id="gradeSubmissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white;">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Grade Submission</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="gradeForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div id="gradeContent">
                        <!-- Content loaded via AJAX -->
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Score (0-100)</label>
                        <input type="number" name="score" class="form-control" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teacher Comments</label>
                        <textarea name="teacher_comments" class="form-control" rows="3" placeholder="Add feedback for the student..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Submit Grade</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
function viewSubmission(id) {
    fetch('/admin/assignment-submissions/' + id + '/view')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const submission = data.submission;
                let content = `
                    <div class="mb-3">
                        <strong>Student:</strong> ${submission.student.child_name} (${submission.student.class_level})
                    </div>
                    <div class="mb-3">
                        <strong>Assignment:</strong> ${submission.assignment.title}
                    </div>
                    <div class="mb-3">
                        <strong>Subject:</strong> ${submission.assignment.subject}
                    </div>
                    <div class="mb-3">
                        <strong>Description:</strong><br>${submission.assignment.description || 'No description'}
                    </div>
                    <hr>
                    <h6>Student's Answers:</h6>
                `;
                
                if (submission.answers) {
                    content += `<div class="mb-3"><strong>Multiple Choice Answers:</strong><pre class="bg-light p-3">${submission.answers}</pre></div>`;
                }
                
                if (submission.theory_answer) {
                    content += `<div class="mb-3"><strong>Theory Answer:</strong><pre class="bg-light p-3">${submission.theory_answer}</pre></div>`;
                }
                
                if (submission.file_path) {
                    content += `<div class="mb-3"><strong>File:</strong> <a href="/storage/${submission.file_path}" target="_blank" class="btn btn-sm btn-primary">Download File</a></div>`;
                }
                
                if (submission.score !== null) {
                    content += `<hr><div class="mb-3"><strong>Score:</strong> ${submission.score}/100</div>`;
                    if (submission.teacher_comments) {
                        content += `<div class="mb-3"><strong>Teacher Comments:</strong><br>${submission.teacher_comments}</div>`;
                    }
                }
                
                document.getElementById('submissionContent').innerHTML = content;
                const modal = new bootstrap.Modal(document.getElementById('viewSubmissionModal'));
                modal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load submission');
        });
}

function gradeSubmission(id) {
    fetch('/admin/assignment-submissions/' + id + '/view')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const submission = data.submission;
                let content = `
                    <div class="mb-3">
                        <strong>Student:</strong> ${submission.student.child_name} (${submission.student.class_level})
                    </div>
                    <div class="mb-3">
                        <strong>Assignment:</strong> ${submission.assignment.title}
                    </div>
                    <div class="mb-3">
                        <strong>Student's Answer:</strong>
                        <pre class="bg-light p-3">${submission.answers || submission.theory_answer || 'No answer provided'}</pre>
                    </div>
                `;
                
                document.getElementById('gradeContent').innerHTML = content;
                document.getElementById('gradeForm').action = '/admin/assignment-submissions/' + id + '/grade';
                const modal = new bootstrap.Modal(document.getElementById('gradeSubmissionModal'));
                modal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load submission');
        });
}
</script>
@endsection
@endsection
