@extends('dashboard.layout')

@section('title', $course->title)
@section('page-title', $course->title)

@section('content')
    <div class="panel" style="margin-bottom: 24px;">
        <div style="display:flex;gap:24px;flex-wrap:wrap;align-items:flex-start;">
            @if($course->thumbnail)
                <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}" style="width:300px;height:180px;object-fit:cover;border-radius:12px;">
            @endif
            <div style="flex:1;min-width:280px;">
                <h2 style="margin:0 0 12px;">{{ $course->title }}</h2>
                <p class="muted" style="margin-bottom:16px;">{{ $course->description }}</p>
                
                <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:16px;">
                    <span class="badge badge-{{ $enrollment ? 'paid' : 'pending' }}">
                        {{ $enrollment ? ucfirst($enrollment->status) : 'Not Enrolled' }}
                    </span>
                    @if($course->is_free)
                        <span class="badge badge-paid">FREE</span>
                    @else
                        <span class="muted">GH₵ {{ number_format($course->price, 2) }}</span>
                    @endif
                    <span class="muted">{{ $course->video_count }} videos</span>
                    <span class="muted">{{ floor($course->total_duration/60) }} min total</span>
                    @if($course->level)
                        <span class="muted">{{ ucfirst($course->level) }}</span>
                    @endif
                </div>
                
                @if(!$enrollment)
                    <a href="{{ route('training.enroll', $course) }}" class="btn btn-primary">
                        @if($course->is_free) Enroll Free @else Enroll Now - GH₵ {{ number_format($course->price, 2) }} @endif
                    </a>
                @elseif($enrollment->progress_percentage > 0)
                    <a href="{{ route('training.video', [$course, $course->modules->first()->videos->first()]) }}" class="btn btn-primary">
                        Continue Learning
                    </a>
                @else
                    <a href="{{ route('training.video', [$course, $course->modules->first()->videos->first()]) }}" class="btn btn-primary">
                        Start Course
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Course Curriculum --}}
    <div class="panel">
        <div class="panel-head">
            <h3>Course Content</h3>
            @if($enrollment)
                <span class="muted">{{ $enrollment->progress_percentage }}% complete</span>
            @endif
        </div>
        
        @foreach($modules as $index => $module)
            <div style="border-bottom:1px solid var(--line);">
                <div style="padding:16px 0;cursor:pointer;" onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display === 'none' ? 'block' : 'none';">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <span style="font-weight:700;color:var(--orange);">Module {{ $index + 1 }}</span>
                            <h4 style="margin:0;">{{ $module->title }}</h4>
                            <span class="muted">{{ $module->video_count }} videos &bull; {{ floor($module->duration/60) }} min</span>
                        </div>
                        <span class="muted" id="moduleToggle{{ $index }}">▼</span>
                    </div>
                </div>
                
                <div style="display:none;padding-left:24px;padding-bottom:16px;" id="moduleContent{{ $index }}">
                    @foreach($module->videos as $video)
                        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--line);">
                            <div style="width:48px;height:27px;background:var(--navy);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--orange);font-size:11px;font-weight:700;">
                                {{ $video->formatted_duration }}
                            </div>
                            <div style="flex:1;">
                                <div style="font-weight:600;">{{ $video->title }}</div>
                                @if($video->description)
                                    <small class="muted">{{ $video->description }}</small>
                                @endif
                            </div>
                            @if($enrollment)
                                @php
                                    $p = $progress[$video->id] ?? null;
                                    $completed = $p && $p->is_completed;
                                @endphp
                                @if($completed)
                                    <span class="badge badge-paid" style="font-size:11px;">✓ Completed</span>
                                @elseif($p && $p->completion_percentage > 0)
                                    <span class="badge badge-pending" style="font-size:11px;">{{ $p->completion_percentage }}%</span>
                                @elseif(!$enrollment->canAccessVideo($video))
                                    <span class="badge badge-cancelled" style="font-size:11px;">Locked</span>
                                @endif
                            @endif
                            <a href="{{ route('training.video', [$course, $video]) }}" 
                               class="btn btn-primary btn-sm" 
                               style="@if(!$enrollment || !$enrollment->canAccessVideo($video)) pointer-events:none;opacity:0.5; @endif">
                                @if(!$enrollment || !$enrollment->canAccessVideo($video)) Locked @elseif($completed) Rewatch @else Watch @endif
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[id^="moduleContent"]').forEach(el => {
        if (el.querySelector('a[href*="training.video"]:not([style*="pointer-events:none"])')) {
            el.style.display = 'block';
            const toggleId = el.id.replace('moduleContent', 'moduleToggle');
            document.getElementById(toggleId).textContent = '▲';
        }
    });
</script>
@endpush