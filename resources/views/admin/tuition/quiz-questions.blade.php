@extends('admin.tuition.layout')

@section('title', 'Quiz Questions')
@section('page-title', 'Quiz Questions Management')

@section('styles')
<style>
    .create-btn {
        background: linear-gradient(135deg, #073336, #073336);
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .create-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(52, 152, 219, 0.4);
        color: white;
    }

    .group-card {
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .group-card:hover {
        border-color: #3498db;
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .subject-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
        background: linear-gradient(135deg, #e8f4fd, #d4ecf9);
        color: #2c3e50;
    }

    .difficulty-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .difficulty-easy { background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; }
    .difficulty-medium { background: linear-gradient(135deg, #f39c12, #f1c40f); color: white; }
    .difficulty-hard { background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; }

    .option-letter {
        width: 25px;
        height: 25px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin-right: 5px;
        font-size: 0.75rem;
    }

    .correct-answer {
        background: linear-gradient(135deg, #d5f4e6, #a9dfbf);
    }
    
    .modal-header{
        background:linear-gradient(135deg, #212529, #312d23) !important;
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 style="color: #2c3e50;"><i class="fas fa-question-circle me-2"></i>Quiz Questions</h4>
        <p class="text-muted mb-0">Manage quiz questions grouped by subject and class</p>
    </div>
    <div class="d-flex gap-3">
        <span class="badge" style="background-color: #073336; font-size: 1rem; padding: 10px 20px;">
            <i class="fas fa-database me-2"></i>{{ $totalQuestions }} Total Questions
        </span>
        <span class="badge" style="background-color: #27ae60; font-size: 1rem; padding: 10px 20px;">
            <i class="fas fa-check-circle me-2"></i>{{ $activeQuestions }} Active
        </span>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0" style="color: #2c3e50;">Questions by Subject & Class</h5>
        <small class="text-muted">Click on a row to view all questions</small>
    </div>
    <button class="create-btn" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
        <i class="fas fa-plus me-2"></i>Add Question
    </button>
</div>

<!-- Question Groups Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: linear-gradient(135deg, #2c3e50, #34495e); color: white;">
                    <tr>
                        <th class="border-0 ps-4">Subject</th>
                        <th class="border-0">Class Level</th>
                        <th class="border-0">Question Set</th>
                        <th class="border-0">Total Questions</th>
                        <th class="border-0">Active Questions</th>
                        <th class="border-0 pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questionGroups as $group)
                    <tr class="group-card" onclick="showQuestions('{{ $group->subject }}', '{{ $group->class_level }}')">
                        <td class="ps-4">
                            <span class="subject-badge">{{ $group->subject }}</span>
                        </td>
                        <td>
                            <span class="badge" style="background-color: #ebedef; color: #2c3e50;">
                                {{ $group->class_level }}
                            </span>
                        </td>
                        <td>
                            @if($group->set_name)
                            <span class="badge" style="background-color: #9b59b6; color: white;">
                                <i class="fas fa-layer-group me-1"></i>{{ $group->set_name }}
                            </span>
                            @else
                            <span class="badge" style="background-color: #95a5a6; color: white;">
                                <i class="fas fa-minus me-1"></i>No Set
                            </span>
                            @endif
                        </td>
                        <td>
                            <strong style="color: #2c3e50;">{{ $group->question_count }}</strong>
                        </td>
                        <td>
                            @if($group->active_count > 0)
                            <span class="badge" style="background-color: #27ae60; color: white;">{{ $group->active_count }}</span>
                            @else
                            <span class="badge" style="background-color: #95a5a6; color: white;">0</span>
                            @endif
                        </td>
                        <td class="pe-4">
                             <button class="btn btn-sm" style="background-color: #27ae60; color: white;" 
                                    onclick="event.stopPropagation(); openAddToSetModal('{{ $group->subject }}', '{{ $group->class_level }}', '{{ $group->set_name ?? '' }}')">
                                <i class="fas fa-plus me-1"></i> Add to Set
                            </button>
                             <button class="btn btn-sm" style="background-color: #f39c12; color: white;" 
                                    onclick="event.stopPropagation(); openAssignToSetModal('{{ $group->subject }}', '{{ $group->class_level }}', '{{ $group->set_name ?? '' }}')">
                                <i class="fas fa-object-group me-1"></i> Assign
                            </button>
                            <button class="btn btn-sm" style="background-color: #073336; color: white;" 
                                    onclick="event.stopPropagation(); showQuestions('{{ $group->subject }}', '{{ $group->class_level }}')">
                                <i class="fas fa-eye me-1"></i>
                            </button>
                            <form action="{{ route('admin.quiz-questions.delete-group') }}" method="POST" style="display:inline;" onclick="event.stopPropagation()">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="subject" value="{{ $group->subject }}">
                                <input type="hidden" name="class_level" value="{{ $group->class_level }}">
                                <input type="hidden" name="set_name" value="{{ $group->set_name }}">
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Delete all {{ $group->question_count }} questions for {{ $group->subject }} - {{ $group->class_level }}?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-question-circle mb-2" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mb-0">No quiz questions yet</p>
                                <small class="text-muted">Click "Add Question" to create your first question</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($questionGroups->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $questionGroups->links() }}
</div>
@endif

<!-- Questions Modal -->
<div class="modal fade" id="questionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #3498db, #2980b9); color: white;">
                <h5 class="modal-title">
                    <i class="fas fa-question-circle me-2"></i>
                    <span id="modalSubject"></span> - <span id="modalClass"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Question</th>
                                <th style="width: 200px;">Options</th>
                                <th style="width: 80px;">Answer</th>
                                <th style="width: 80px;">Difficulty</th>
                                <th style="width: 80px;">Time</th>
                                <th style="width: 80px;">Status</th>
                                <th style="width: 100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="questionsModalBody">
                            <tr>
                                <td colspan="8" class="text-center text-muted">Loading...</td>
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

<!-- Create Question Modal -->
<div class="modal fade" id="createQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #34495e, #34495e); color: white;">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Create Quiz Question</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.create-question') }}" method="POST" id="createQuestionForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <select class="form-select" name="subject" required>
                                    <option value="">Select Subject</option>
                                    <option value="Mathematics">Mathematics</option>
                                    <option value="English Language">English Language</option>
                                    <option value="Science">Science</option>
                                    <option value="Social Studies">Social Studies</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Class Level</label>
                                <select class="form-select" name="class_level" required>
                                    <option value="">Select Class Level</option>
                                    <optgroup label="Primary School">
                                        <option value="Primary 1">Primary 1</option>
                                        <option value="Primary 2">Primary 2</option>
                                        <option value="Primary 3">Primary 3</option>
                                        <option value="Primary 4">Primary 4</option>
                                        <option value="Primary 5">Primary 5</option>
                                        <option value="Primary 6">Primary 6</option>
                                    </optgroup>
                                    <optgroup label="Junior High School">
                                        <option value="JHS 1">JHS 1</option>
                                        <option value="JHS 2">JHS 2</option>
                                        <option value="JHS 3">JHS 3</option>
                                    </optgroup>
                                    <optgroup label="Senior High School">
                                        <option value="SHS 1">SHS 1</option>
                                        <option value="SHS 2">SHS 2</option>
                                        <option value="SHS 3">SHS 3</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Question Set/Bank Name</label>
                                <input type="text" class="form-control" name="set_name" placeholder="e.g., Week 1, Set A, Midterm">
                                <small class="text-muted">Optional - create separate question banks</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Question</label>
                        <textarea class="form-control" name="question" rows="2" placeholder="Enter your question here..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Difficulty</label>
                        <select class="form-select" name="difficulty" required>
                            <option value="easy">Easy</option>
                            <option value="medium">Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Time Limit (minutes)</label>
                        <input type="number" class="form-control" name="time_limit" placeholder="Enter time limit in minutes" min="1" max="120" value="10">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Options</label>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text">A</span>
                                    <input type="text" class="form-control" name="option_a" placeholder="Option A" required>
                                    <div class="input-group-text">
                                        <input class="form-check-input" type="radio" name="correct_answer" value="a">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text">B</span>
                                    <input type="text" class="form-control" name="option_b" placeholder="Option B" required>
                                    <div class="input-group-text">
                                        <input class="form-check-input" type="radio" name="correct_answer" value="b">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text">C</span>
                                    <input type="text" class="form-control" name="option_c" placeholder="Option C" required>
                                    <div class="input-group-text">
                                        <input class="form-check-input" type="radio" name="correct_answer" value="c">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text">D</span>
                                    <input type="text" class="form-control" name="option_d" placeholder="Option D" required>
                                    <div class="input-group-text">
                                        <input class="form-check-input" type="radio" name="correct_answer" value="d">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">Select the radio button next to the correct answer</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Explanation (Optional)</label>
                        <textarea class="form-control" name="explanation" rows="2" placeholder="Explain why this is the correct answer..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="create-btn" id="createQuestionBtn">Create Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Question to Set Modal -->
<div class="modal fade" id="addToSetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white;">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add Question to Set</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.create-question') }}" method="POST" id="addToSetForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="addToSetSubject" name="subject">
                    <input type="hidden" id="addToSetClassLevel" name="class_level">
                    <input type="hidden" id="addToSetName" name="set_name">
                    
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Adding questions to: <strong id="setInfo"></strong>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Question</label>
                        <textarea class="form-control" name="question" rows="2" placeholder="Enter your question here..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Difficulty</label>
                        <select class="form-select" name="difficulty" required>
                            <option value="easy">Easy</option>
                            <option value="medium">Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Time Limit (minutes)</label>
                        <input type="number" class="form-control" name="time_limit" placeholder="Enter time limit in minutes" min="1" max="120" value="10">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Options</label>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text">A</span>
                                    <input type="text" class="form-control" name="option_a" placeholder="Option A" required>
                                    <div class="input-group-text">
                                        <input class="form-check-input" type="radio" name="correct_answer" value="a">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text">B</span>
                                    <input type="text" class="form-control" name="option_b" placeholder="Option B" required>
                                    <div class="input-group-text">
                                        <input class="form-check-input" type="radio" name="correct_answer" value="b">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text">C</span>
                                    <input type="text" class="form-control" name="option_c" placeholder="Option C" required>
                                    <div class="input-group-text">
                                        <input class="form-check-input" type="radio" name="correct_answer" value="c">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text">D</span>
                                    <input type="text" class="form-control" name="option_d" placeholder="Option D" required>
                                    <div class="input-group-text">
                                        <input class="form-check-input" type="radio" name="correct_answer" value="d">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">Select the radio button next to the correct answer</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Explanation (Optional)</label>
                        <textarea class="form-control" name="explanation" rows="2" placeholder="Explain why this is the correct answer..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="create-btn" id="addToSetBtn">Add Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Assign Existing Questions to Set Modal -->
<div class="modal fade" id="assignToSetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #f39c12, #e67e22); color: white;">
                <h5 class="modal-title"><i class="fas fa-object-group me-2"></i>Assign Questions to Set</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="assignSubject" name="subject">
                <input type="hidden" id="assignClassLevel" name="class_level">
                <input type="hidden" id="assignCurrentSet" name="current_set">
                
                <div class="alert alert-warning mb-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Assign questions from: <strong id="assignSetInfo"></strong>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">New Set Name</label>
                    <input type="text" class="form-control" id="newSetName" placeholder="e.g., Week 2, Midterm, Set B">
                    <small class="text-muted">Enter a name to create a new set. Questions will be moved to this set.</small>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    This will assign ALL questions from this subject/class to the new set.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="create-btn" id="assignToSetBtn" onclick="assignQuestionsToSet()">Assign to Set</button>
            </div>
        </div>
    </div>
</div>
<script>
let currentSubject = '';
let currentClassLevel = '';
let currentSetName = '';
let currentPage = 1;

function showQuestions(subject, classLevel, setName = '', page = 1) {
    currentSubject = subject;
    currentClassLevel = classLevel;
    currentSetName = setName;
    currentPage = page;
    
    // Handle empty setName - treat as no set
    if (setName === 'null' || setName === 'undefined' || setName === '') {
        currentSetName = '';
    }
    
    document.getElementById('modalSubject').textContent = subject;
    document.getElementById('modalClass').textContent = classLevel + (currentSetName ? ' - ' + currentSetName : '');
    document.getElementById('questionsModalBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted">Loading...</td></tr>';
    
    const modal = new bootstrap.Modal(document.getElementById('questionsModal'));
    modal.show();
    
    // Build URL with optional set_name parameter
    let url = '{{ route("admin.quiz-questions.list") }}?subject=' + encodeURIComponent(subject) + '&class_level=' + encodeURIComponent(classLevel) + '&page=' + page;
    if (currentSetName) {
        url += '&set_name=' + encodeURIComponent(currentSetName);
    }
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.questions.length === 0) {
                document.getElementById('questionsModalBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted">No questions found</td></tr>';
            } else {
                let html = '';
                data.questions.forEach(function(question, index) {
                    const diffClass = question.difficulty === 'easy' ? 'difficulty-easy' : (question.difficulty === 'medium' ? 'difficulty-medium' : 'difficulty-hard');
                    const isActive = question.is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                    const timeLimit = question.time_limit ? question.time_limit + ' min' : '-';
                    const setBadge = question.set_name ? '<span class="badge bg-info ms-2" style="font-size:0.7rem;">' + question.set_name + '</span>' : '';
                    
                    html += '<tr>';
                    html += '<td>' + ((data.current_page - 1) * 10 + index + 1) + '</td>';
                    html += '<td>' + question.question + setBadge + '</td>';
                    html += '<td><small>' +
                        '<span class="option-letter">A</span>' + question.option_a.substring(0, 20) + '<br>' +
                        '<span class="option-letter">B</span>' + question.option_b.substring(0, 20) + '<br>' +
                        '<span class="option-letter">C</span>' + question.option_c.substring(0, 20) + '<br>' +
                        '<span class="option-letter">D</span>' + question.option_d.substring(0, 20) +
                        '</small></td>';
                    html += '<td><span class="badge bg-success">' + question.correct_answer.toUpperCase() + '</span></td>';
                    html += '<td><span class="difficulty-badge ' + diffClass + '">' + (question.difficulty || 'easy') + '</span></td>';
                    html += '<td>' + timeLimit + '</td>';
                    html += '<td>' + isActive + '</td>';
                    html += '<td>';
                    html += '<form action="/admin/quiz-questions/' + question.id + '" method="POST">';
                    html += '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
                    html += '<input type="hidden" name="_method" value="DELETE">';
                    html += '<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Delete this question?\')"><i class="fas fa-trash"></i></button>';
                    html += '</form>';
                    html += '</td>';
                    html += '</tr>';
                });
                
                // Add pagination
                if (data.total_pages > 1) {
                    html += '<tr><td colspan="8" class="text-center">';
                    html += '<nav><ul class="pagination justify-content-center mb-0">';
                    
                    // Previous button
                    if (data.current_page > 1) {
                        html += '<li class="page-item"><a class="page-link" href="#" onclick="event.preventDefault(); showQuestions(currentSubject, currentClassLevel, currentSetName, ' + (data.current_page - 1) + ')">Previous</a></li>';
                    }
                    
                    // Page numbers
                    for (let i = 1; i <= data.total_pages; i++) {
                        const active = i === data.current_page ? 'active' : '';
                        html += '<li class="page-item ' + active + '"><a class="page-link" href="#" onclick="event.preventDefault(); showQuestions(currentSubject, currentClassLevel, currentSetName, ' + i + ')">' + i + '</a></li>';
                    }
                    
                    // Next button
                    if (data.current_page < data.total_pages) {
                        html += '<li class="page-item"><a class="page-link" href="#" onclick="event.preventDefault(); showQuestions(currentSubject, currentClassLevel, currentSetName, ' + (data.current_page + 1) + ')">Next</a></li>';
                    }
                    
                    html += '</ul></nav></td></tr>';
                }
                
                document.getElementById('questionsModalBody').innerHTML = html;
            }
        })
        .catch(error => {
            document.getElementById('questionsModalBody').innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error loading questions</td></tr>';
        });
}

// Handle form submission
document.getElementById('createQuestionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const btn = document.getElementById('createQuestionBtn');
    const originalBtnHTML = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
    
    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Question created successfully!');
            form.reset();
            form.querySelectorAll('input[name="correct_answer"]').forEach(radio => radio.checked = false);
            bootstrap.Modal.getInstance(document.getElementById('createQuestionModal')).hide();
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Something went wrong'));
        }
    })
    .catch(error => {
        alert('Error creating question. Please try again.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalBtnHTML;
    });
});

// Open Add to Set modal
function openAddToSetModal(subject, classLevel, setName) {
    document.getElementById('addToSetSubject').value = subject;
    document.getElementById('addToSetClassLevel').value = classLevel;
    document.getElementById('addToSetName').value = setName || '';
    
    // Show set info
    const setInfo = setName ? subject + ' - ' + classLevel + ' - ' + setName : subject + ' - ' + classLevel + ' (No Set)';
    document.getElementById('setInfo').textContent = setInfo;
    
    // Reset form
    document.getElementById('addToSetForm').reset();
    document.getElementById('addToSetForm').querySelectorAll('input[name="correct_answer"]').forEach(radio => radio.checked = false);
    
    const modal = new bootstrap.Modal(document.getElementById('addToSetModal'));
    modal.show();
}

// Handle Add to Set form submission
document.getElementById('addToSetForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const btn = document.getElementById('addToSetBtn');
    const originalBtnHTML = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    
    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Question added to set successfully!');
            bootstrap.Modal.getInstance(document.getElementById('addToSetModal')).hide();
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Something went wrong'));
        }
    })
    .catch(error => {
        alert('Error adding question. Please try again.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalBtnHTML;
    });
});

// Open Assign to Set modal
function openAssignToSetModal(subject, classLevel, currentSet) {
    document.getElementById('assignSubject').value = subject;
    document.getElementById('assignClassLevel').value = classLevel;
    document.getElementById('assignCurrentSet').value = currentSet || '';
    
    const setInfo = currentSet ? subject + ' - ' + classLevel + ' - ' + currentSet : subject + ' - ' + classLevel + ' (No Set)';
    document.getElementById('assignSetInfo').textContent = setInfo;
    document.getElementById('newSetName').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('assignToSetModal'));
    modal.show();
}

// Assign questions to set
function assignQuestionsToSet() {
    const subject = document.getElementById('assignSubject').value;
    const classLevel = document.getElementById('assignClassLevel').value;
    const currentSet = document.getElementById('assignCurrentSet').value;
    const newSetName = document.getElementById('newSetName').value.trim();
    
    if (!newSetName) {
        alert('Please enter a new set name');
        return;
    }
    
    if (!confirm('Assign all questions from this group to set "' + newSetName + '"?')) {
        return;
    }
    
    const btn = document.getElementById('assignToSetBtn');
    const originalBtnHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Assigning...';
    
    fetch('{{ route("admin.quiz-questions.assign-set") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            subject: subject,
            class_level: classLevel,
            current_set: currentSet,
            new_set_name: newSetName
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Questions assigned to set successfully!');
            bootstrap.Modal.getInstance(document.getElementById('assignToSetModal')).hide();
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Something went wrong'));
        }
    })
    .catch(error => {
        alert('Error assigning questions. Please try again.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalBtnHTML;
    });
}
</script>
@endsection
