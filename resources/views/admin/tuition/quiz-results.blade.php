@extends('admin.tuition.layout')

@section('title', "Quiz Results - {$student->child_name}")

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 style="color: var(--primary-color);">
            <i class="fas fa-clipboard-check me-2"></i>Quiz Results
        </h4>
        <p class="text-muted mb-0">Student: {{ $student->child_name }} | Subject: {{ $subject }}</p>
    </div>
    <a href="{{ url()->previous() }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back
    </a>
</div>

<!-- Score Summary Card -->
<div class="content-card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Performance Summary</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 text-center mb-3">
                <div class="score-circle mx-auto mb-2" style="
                    width: 100px;
                    height: 100px;
                    border-radius: 50%;
                    background: {{ $score >= 70 ? 'linear-gradient(135deg, #27ae60, #2ecc71)' : ($score >= 50 ? 'linear-gradient(135deg, #f39c12, #f1c40f)' : 'linear-gradient(135deg, #e74c3c, #c0392b)') }};
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                ">
                    <span style="font-size: 1.8rem; font-weight: 700;">{{ $score }}%</span>
                </div>
                <p class="text-muted mb-0">Final Score</p>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stat-icon mx-auto mb-2" style="background: linear-gradient(135deg, #27ae60, #2ecc71);">
                    <i class="fas fa-check"></i>
                </div>
                <h4 class="text-success mb-1">{{ $correct }}</h4>
                <p class="text-muted mb-0">Correct Answers</p>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stat-icon mx-auto mb-2" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
                    <i class="fas fa-times"></i>
                </div>
                <h4 class="text-danger mb-1">{{ $total - $correct }}</h4>
                <p class="text-muted mb-0">Wrong Answers</p>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stat-icon mx-auto mb-2" style="background: linear-gradient(135deg, #3498db, #2980b9);">
                    <i class="fas fa-list-ol"></i>
                </div>
                <h4 class mb-1>{{ $total }}</h4>
                <p class="text-muted mb-0">Total Questions</p>
            </div>
        </div>
        
        @if($setName)
        <div class="mt-3 p-3 bg-light rounded">
            <strong>Set:</strong> {{ $setName }} | 
            <strong>Attempted:</strong> {{ $attemptDate->format('M d, Y \a\t h:i A') }}
        </div>
        @endif
    </div>
</div>

<!-- Questions Review -->
<div class="content-card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list-check me-2"></i>Question Review</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Question</th>
                        <th style="width: 150px;">Your Answer</th>
                        <th style="width: 150px;">Correct</th>
                        <th style="width: 80px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attempts as $index => $attempt)
                    <tr class="{{ $attempt->is_correct ? '' : 'table-danger' }}">
                        <td class="fw-bold">{{ $index + 1 }}</td>
                        <td>
                            <p class="mb-1 fw-semibold">{{ $attempt->question->question }}</p>
                            <div class="small text-muted">
                                <div class="mb-1">A) {{ $attempt->question->option_a }}</div>
                                <div class="mb-1">B) {{ $attempt->question->option_b }}</div>
                                <div class="mb-1">C) {{ $attempt->question->option_c }}</div>
                                <div>D) {{ $attempt->question->option_d }}</div>
                            </div>
                        </td>
                        <td>
                            @if($attempt->selected_answer)
                            <span class="badge bg-{{ $attempt->is_correct ? 'success' : 'danger' }}">
                                {{ strtoupper($attempt->selected_answer) }}
                            </span>
                            @else
                            <span class="badge bg-secondary">Not answered</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-success">{{ strtoupper($attempt->question->correct_answer) }}</span>
                        </td>
                        <td>
                            @if($attempt->is_correct)
                            <span class="badge bg-success">
                                <i class="fas fa-check me-1"></i>Correct
                            </span>
                            @else
                            <span class="badge bg-danger">
                                <i class="fas fa-times me-1"></i>Wrong
                            </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection