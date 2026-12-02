@extends('admin.tuition.layout')

@section('title', 'Assessments')
@section('page-title', 'Monthly Assessments & Quiz Scores')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1" style="color: #2c3e50;">Monthly Assessments</h4>
        <p class="text-muted mb-0">Track student performance and scores</p>
    </div>
    <div>
        <span class="badge" style="background-color: #2c3e50; font-size: 1rem; padding: 10px 20px;">
            <i class="fas fa-clipboard-check me-2"></i>{{ $assessments->count() }} Results
        </span>
    </div>
</div>

<!-- Quiz Scores Section -->
@if($quizScores->count() > 0)
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 text-white" style="background-color: #051212;">
        <h5 class="mb-0"><i class="fas fa-brain me-2"></i>Quiz Test Scores (%)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="border-0 ps-4">Student</th>
                        <th class="border-0">Total Sessions</th>
                        <th class="border-0">Questions Answered</th>
                        <th class="border-0">Correct Answers</th>
                        <th class="border-0">Score (%)</th>
                        <th class="border-0 pe-4">Performance</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quizScores as $quiz)
                    <tr style="cursor: pointer;" onclick="showQuizSessions({{ $quiz->student_id }}, '{{ $quiz->student->child_name ?? 'N/A' }}')" title="Click to view session details">
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <!--<div class="rounded-circle d-flex align-items-center justify-content-center me-2" -->
                                <!--     style="width: 35px; height: 35px; background-color: #9b59b6; color: white; font-weight: bold; font-size: 0.8rem;">-->
                                <!--    {{ strtoupper(substr($quiz->student->child_name ?? 'N/A', 0, 1)) }}-->
                                <!--</div>-->
                                <div>
                                    <strong style="color: #2c3e50;">{{ $quiz->student->child_name ?? 'N/A' }}</strong>
                                    <br><small class="text-muted">{{ $quiz->student->class_level ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background-color: #3498db; color: white;">
                                <i class="fas fa-play me-1"></i>{{ $quiz->total_sessions }} Sessions
                            </span>
                        </td>
                        <td>{{ $quiz->total_questions }}</td>
                        <td>
                            <span style="color: #27ae60; font-weight: 600;">{{ $quiz->correct_answers }}</span>
                        </td>
                        <td>
                            @php
                                $percentage = $quiz->total_questions > 0 ? round(($quiz->correct_answers / $quiz->total_questions) * 100, 1) : 0;
                                $scoreColor = $percentage >= 80 ? '#27ae60' : ($percentage >= 60 ? '#3498db' : ($percentage >= 40 ? '#f39c12' : '#e74c3c'));
                            @endphp
                            <div class="d-flex align-items-center">
                                <div class="progress me-2" style="width: 60px; height: 8px; background-color: #ebedef;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%; background-color: {{ $scoreColor }};"></div>
                                </div>
                                <strong style="color: {{ $scoreColor }};">{{ $percentage }}%</strong>
                            </div>
                        </td>
                        <td class="pe-4">
                            @if($percentage >= 80)
                            <span class="badge" style="background-color: #27ae60; color: white;"><i class="fas fa-star me-1"></i>Excellent</span>
                            @elseif($percentage >= 60)
                            <span class="badge" style="background-color: #3498db; color: white;"><i class="fas fa-thumbs-up me-1"></i>Good</span>
                            @elseif($percentage >= 40)
                            <span class="badge" style="background-color: #f39c12; color: white;"><i class="fas fa-exclamation-circle me-1"></i>Needs Improvement</span>
                            @else
                            <span class="badge" style="background-color: #e74c3c; color: white;"><i class="fas fa-times-circle me-1"></i>Poor</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 text-white" style="background-color: #9b59b6;">
        <h5 class="mb-0"><i class="fas fa-brain me-2"></i>Quiz Test Scores (%)</h5>
    </div>
    <div class="card-body text-center py-4">
        <div class="text-muted">
            <i class="fas fa-brain mb-2" style="font-size: 2rem; color: #ccc;"></i>
            <p class="mb-0">No quiz attempts yet</p>
            <small class="text-muted">Students will appear here after completing quiz tests</small>
        </div>
    </div>
</div>
@endif

<!-- Add Assessment -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 text-white" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add Assessment Result</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.create-assessment') }}" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label class="form-label fw-semibold">Student</label>
                <select name="student_id" class="form-select" required>
                    <option value="">Select Student</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->child_name }} ({{ $student->class_level }})</option>
                    @endforeach
                </select>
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
                <label class="form-label fw-semibold">Month</label>
                <select name="month" class="form-select" required>
                    <option value="January">January</option>
                    <option value="February">February</option>
                    <option value="March">March</option>
                    <option value="April">April</option>
                    <option value="May">May</option>
                    <option value="June">June</option>
                    <option value="July">July</option>
                    <option value="August">August</option>
                    <option value="September">September</option>
                    <option value="October">October</option>
                    <option value="November">November</option>
                    <option value="December">December</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Year</label>
                <select name="year" class="form-select" required>
                    @for($y = date('Y'); $y >= 2020; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Score (%)</label>
                <input type="number" name="score" class="form-control" min="0" max="100" step="0.01" placeholder="0-100">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Comments</label>
                <textarea name="comments" class="form-control" rows="2" placeholder="Add teacher comments..."></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn text-white" style="background-color: #2c3e50;">
                    <i class="fas fa-plus me-2"></i>Add Assessment
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Assessments List -->
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 text-white d-flex justify-content-between align-items-center" style="background-color: #2c3e50;">
        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Assessment Results</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="border-0 ps-4">Student</th>
                        <th class="border-0">Subject</th>
                        <th class="border-0">Month</th>
                        <th class="border-0">Year</th>
                        <th class="border-0">Score</th>
                        <th class="border-0">Comments</th>
                        <th class="border-0 pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assessments as $assessment)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <!--<div class="rounded-circle d-flex align-items-center justify-content-center me-2" -->
                                <!--     style="width: 35px; height: 35px; background-color: #3498db; color: white; font-weight: bold; font-size: 0.8rem;">-->
                                <!--    {{ strtoupper(substr($assessment->student->child_name, 0, 1)) }}-->
                                <!--</div>-->
                                <div>
                                    <strong style="color: #2c3e50;">{{ $assessment->student->child_name }}</strong>
                                    <br><small class="text-muted">{{ $assessment->student->class_level }}</small>
                                </div>
                            </div>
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
                            <span class="badge" style="background-color: {{ $subjectColors[$assessment->subject] ?? '#2c3e50' }}; color: white;">
                                {{ $assessment->subject }}
                            </span>
                        </td>
                        <td><span class="badge" style="background-color: #ebedef; color: #2c3e50;">{{ $assessment->month }}</span></td>
                        <td>{{ $assessment->year }}</td>
                        <td>
                            @if($assessment->score)
                            @php
                                $scoreColor = $assessment->score >= 80 ? '#27ae60' : ($assessment->score >= 60 ? '#3498db' : ($assessment->score >= 40 ? '#f39c12' : '#e74c3c'));
                            @endphp
                            <div class="d-flex align-items-center">
                                <div class="progress me-2" style="width: 60px; height: 8px; background-color: #ebedef;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $assessment->score }}%; background-color: {{ $scoreColor }};"></div>
                                </div>
                                <strong style="color: {{ $scoreColor }};">{{ $assessment->score }}%</strong>
                            </div>
                            @else
                            <span class="text-muted">Pending</span>
                            @endif
                        </td>
                        <td class="pe-4">
                            <small class="text-muted">{{ $assessment->comments ?? '-' }}</small>
                        </td>
                        <td class="pe-4">
                            <form action="{{ route('admin.delete-assessment', $assessment->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                        onclick="return confirm('Are you sure you want to delete this assessment?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-clipboard-list mb-2" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mb-0">No assessments found</p>
                                <small class="text-muted">Add your first assessment above</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(isset($assessments) && $assessments->hasPages())
    <div class="card-footer bg-white">
        {{ $assessments->links() }}
    </div>
    @endif
</div>

<!-- Quiz Sessions Modal -->
<div class="modal fade" id="quizSessionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #2c3e50, #2c3e50); color: white;">
                <h5 class="modal-title"><i class="fas fa-brain me-2"></i>Quiz Session Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <h6 style="color: #2c3e50;">Student: <span id="modalStudentName" class="fw-bold"></span></h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th>Session</th>
                                <th>Date & Time</th>
                                <th>Questions</th>
                                <th>Correct</th>
                                <th>Score (%)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="modalSessionBody">
                            <tr>
                                <td colspan="6" class="text-center text-muted">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showQuizSessions(studentId, studentName) {
    const modal = new bootstrap.Modal(document.getElementById('quizSessionsModal'));
    document.getElementById('modalStudentName').textContent = studentName;
    document.getElementById('modalSessionBody').innerHTML = '<tr><td colspan="6" class="text-center text-muted">Loading...</td></tr>';
    
    modal.show();
    
    fetch('/admin/quiz-scores/' + studentId)
        .then(response => response.json())
        .then(data => {
            if (data.sessions.length === 0) {
                document.getElementById('modalSessionBody').innerHTML = '<tr><td colspan="5" class="text-center text-muted">No sessions found</td></tr>';
            } else {
                let html = '';
                data.sessions.forEach(function(session, index) {
                    const badgeClass = session.score_class === 'success' ? 'bg-success' : (session.score_class === 'primary' ? 'bg-dark' : (session.score_class === 'warning' ? 'bg-warning' : 'bg-danger'));
                    html += '<tr>';
                    html += '<td><span class="badge bg-secondary">' + (session.set_name ? session.set_name : (index + 1)) + '</span></td>';
                    html += '<td>' + session.answered_at + '</td>';
                    html += '<td>' + session.total_questions + '</td>';
                    html += '<td style="color: #27ae60; font-weight: 600;">' + session.correct_answers + '</td>';
                    html += '<td><span class="badge ' + badgeClass + '" style="font-size: 0.9rem;">' + session.percentage + '%</span></td>';
                     html += '<td><a href="/admin/quiz-results/' + studentId + '/' + session.session_id + '" class="btn btn-sm btn-dark" title="View Details"><i class="fas fa-eye"></i> View</a></td>';
                    html += '</tr>';
                });
                document.getElementById('modalSessionBody').innerHTML = html;
            }
        })
        .catch(error => {
            document.getElementById('modalSessionBody').innerHTML = '<tr><td colspan="5" class="text-center text-danger">Error loading sessions</td></tr>';
        });
}
</script>
@endsection
