@extends('dashboard.layout')

@section('title', 'My Training Dashboard')
@section('page-title', 'Training Courses')

@section('content')
    {{-- Available Courses --}}
    <div class="panel" style="margin-bottom: 24px;">
        <div class="panel-head">
            <h3>Available Courses</h3>
        </div>
        
        @if($availableCourses->isEmpty())
            <p class="muted" style="padding: 40px; text-align: center;">No new courses available at the moment.</p>
        @else
            <div class="cat-grid">
                @foreach($availableCourses as $course)
                    <article class="card cat-card" data-tilt>
                        <div class="card-icon">{{ $course->thumbnail ? '<img src="'.asset($course->thumbnail).'" style="width:100%;height:120px;object-fit:cover;border-radius:8px;">' : '⚒' }}</div>
                        <h3 style="font-size:16px;margin-bottom:6px;">{{ $course->title }}</h3>
                        <span class="cat-count">{{ $course->video_count }} videos &bull; {{ floor($course->total_duration/60) }} min</span>
                        <div style="margin-top:12px;">
                            @if($course->is_free)
                                <span class="badge badge-paid">FREE</span>
                            @else
                                <span class="muted">GH₵ {{ number_format($course->price, 2) }}</span>
                            @endif
                        </div>
                        <a href="{{ route('training.course', $course) }}" class="btn btn-primary btn-sm" style="margin-top:12px;width:100%;">
                            @if($course->is_free) Enroll Free @else View Details @endif
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    {{-- My Enrolled Courses --}}
    <div class="panel">
        <div class="panel-head">
            <h3>My Courses</h3>
        </div>
        
        @if($enrollments->isEmpty())
            <p class="muted" style="padding: 40px; text-align: center;">You haven't enrolled in any courses yet.</p>
        @else
            <div class="cat-grid">
                @foreach($enrollments as $enrollment)
                    <article class="card cat-card" data-tilt>
                        <div class="card-icon">{{ $enrollment->course->thumbnail ? '<img src="'.asset($enrollment->course->thumbnail).'" style="width:100%;height:120px;object-fit:cover;border-radius:8px;">' : '⚒' }}</div>
                        <h3 style="font-size:16px;margin-bottom:6px;">{{ $enrollment->course->title }}</h3>
                        
                        <div style="margin-bottom:10px;">
                            <div style="height:8px;background:var(--line);border-radius:99px;overflow:hidden;">
                                <div style="height:100%;width:{{ $enrollment->progress_percentage }}%;background:var(--orange);transition:width .3s;"></div>
                            </div>
                            <small class="muted">{{ $enrollment->progress_percentage }}% complete</small>
                        </div>
                        
                        <span class="badge badge-{{ $enrollment->status === 'active' ? 'paid' : ($enrollment->status === 'completed' ? 'paid' : 'pending') }}">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                        
                        <a href="{{ route('training.course', $enrollment->course) }}" class="btn btn-primary btn-sm" style="margin-top:12px;width:100%;">
                            Continue Learning
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection