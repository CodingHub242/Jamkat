@extends('tuition.layout')

@section('title', 'Enrollment Successful')

@section('content')
<div class="hero-section" style="background: linear-gradient(135deg, #2c3e50, #34495e);">
    <div class="container text-center">
        <h1 class="display-4 mb-3"><i class="fas fa-check-circle me-2"></i>Enrollment Successful!</h1>
        <p class="lead">Welcome to Focus Home Based Extra Tuition</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card mb-4">
                <div class="card-header text-white" style="background-color: #2c3e50;">
                    <h4 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Student Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Student Name:</strong> {{ $student->child_name }}</p>
                            <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
                            <p><strong>Class Level:</strong> {{ $student->class_level }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Parent/Guardian:</strong> {{ $student->parent_guardian }}</p>
                            <p><strong>Phone:</strong> {{ $student->phone_number }}</p>
                            <p><strong>Location:</strong> {{ $student->location }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header text-white" style="background-color: #2c3e50;">
                    <h4 class="mb-0"><i class="fas fa-book me-2"></i>Enrolled Subjects</h4>
                </div>
                <div class="card-body">
                    @php
                        $subjects = json_decode($student->subjects);
                    @endphp
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($subjects as $subject)
                        <span class="badge" style="background-color: #2c3e50; font-size: 1rem; padding: 10px 15px;">
                            <i class="fas fa-check-circle me-1"></i>{{ $subject }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header text-white" style="background-color: #2c3e50;">
                    <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Class Schedule</h4>
                </div>
                <div class="card-body">
                    @if($schedules->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead style="background-color: #2c3e50; color: white;">
                                <tr>
                                    <th>Day</th>
                                    <th>Subject</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($schedules as $schedule)
                                <tr>
                                    <td>
                                        <span class="badge" style="background-color: #2c3e50;">{{ ucfirst($schedule->day_of_week) }}</span>
                                    </td>
                                    <td>{{ $schedule->subject }}</td>
                                    <td>{{ date('h:i A', strtotime($schedule->start_time)) }} - {{ date('h:i A', strtotime($schedule->end_time)) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted">Schedule will be provided soon.</p>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header text-white" style="background-color: #2c3e50;">
                    <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Important Information</h4>
                </div>
                <div class="card-body">
                    <ul>
                        <li class="mb-2">Please arrive 20 minutes before each class session.</li>
                        <li class="mb-2">Monthly assessments will be conducted to track progress.</li>
                        <li class="mb-2">Assignments will be shared through the student portal.</li>
                        <li class="mb-2">For any inquiries, contact us at +233 543 049 600.</li>
                        <li class="mb-2">Classes can begin immediately - payment can be made at your convenience.</li>
                    </ul>
                </div>
            </div>

            <div class="text-center mb-5">
                <a href="{{ route('tuition.enrollment') }}" class="btn text-white" style="background-color: #2c3e50;">
                    <i class="fas fa-home me-2"></i>Return to Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
