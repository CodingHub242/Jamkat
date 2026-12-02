@extends('dashboard.layout')

@section('title', $video->title . ' - ' . $course->title)
@section('page-title', $video->title)

@section('content')
    <div class="dash-grid" style="grid-template-columns: 1fr 380px;">
        {{-- Video Player --}}
        <div class="panel" style="padding:0;">
            <div style="aspect-ratio:16/9;background:#000;position:relative;">
                <video id="trainingVideo" 
                       controls 
                       style="width:100%;height:100%;"
                       data-video-id="{{ $video->id }}"
                       data-enrollment-id="{{ $enrollment->id ?? '' }}">
                    <source src="{{ $video->video_url }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                @if($video->thumbnail)
                    <div id="videoPoster" style="position:absolute;inset:0;background:url('{{ asset($video->thumbnail) }}') center/cover;pointer-events:none;"></div>
                @endif
            </div>
            
            <div style="padding:20px;">
                <h3 style="margin:0 0 8px;">{{ $video->title }}</h3>
                @if($video->description)
                    <p class="muted" style="margin:0 0 16px;">{{ $video->description }}</p>
                @endif
                
                <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                    @if($prevVideo)
                        <a href="{{ route('training.video', [$course, $prevVideo]) }}" class="btn btn-outline btn-sm">← Previous</a>
                    @endif
                    
                    <div style="flex:1;min-width:200px;">
                        <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px;">Progress</label>
                        <div style="height:8px;background:var(--line);border-radius:99px;overflow:hidden;">
                            <div id="progressBar" style="height:100%;width:{{ $progress->completion_percentage ?? 0 }}%;background:var(--orange);transition:width .3s;"></div>
                        </div>
                        <small class="muted" id="progressText">{{ $progress->completion_percentage ?? 0 }}% watched</small>
                    </div>
                    
                    @if($nextVideo)
                        <a href="{{ route('training.video', [$course, $nextVideo]) }}" class="btn btn-primary btn-sm">Next →</a>
                    @elseif($enrollment && $enrollment->progress_percentage >= 100)
                        <button class="btn btn-primary btn-sm" disabled>Course Complete ✓</button>
                    @endif
                </div>
                
                @if($video->resources && count($video->resources))
                    <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--line);">
                        <h4 style="margin:0 0 12px;">Resources</h4>
                        <div style="display:flex;gap:12px;flex-wrap:wrap;">
                            @foreach($video->resources as $resource)
                                <a href="{{ $resource['url'] }}" target="_blank" class="btn btn-outline btn-sm">
                                    {{ $resource['name'] ?? 'Download' }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar: Course Navigation --}}
        <div class="panel" style="height:fit-content;position:sticky;top:100px;">
            <h4 style="margin:0 0 16px;padding-bottom:12px;border-bottom:1px solid var(--line);">Course Content</h4>
            
            @foreach($modules as $mIndex => $module)
                <div style="margin-bottom:16px;">
                    <div style="font-weight:700;color:var(--orange);font-size:12px;margin-bottom:8px;">
                        Module {{ $mIndex + 1 }}: {{ $module->title }}
                    </div>
                    @foreach($module->videos as $v)
                        @php
                            $isCurrent = $v->id === $video->id;
                            $p = $progress ? ($progress->video_id === $v->id ? $progress : null) : null;
                            $completed = $p && $p->is_completed;
                        @endphp
                        <a href="{{ route('training.video', [$course, $v]) }}"
                           class="d-block"
                           style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:8px;margin-bottom:4px;text-decoration:none;color:inherit;transition:.2s;{{ $isCurrent ? 'background:rgba(255,138,24,.12);border:1px solid var(--orange);' : '' }} {{ !$enrollment || !$enrollment->canAccessVideo($v) ? 'opacity:0.5;pointer-events:none;' : '' }}">
                            <span style="width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;{{ $completed ? 'background:var(--orange);color:#111b29;' : 'background:var(--line);color:var(--muted);' }}">
                                @if($completed) ✓ @else {{ $loop->iteration }} @endif
                            </span>
                            <span style="flex:1;font-size:13px;{{ $completed ? 'text-decoration:line-through;color:var(--muted);' : '' }}">{{ $v->title }}</span>
                            <span class="muted" style="font-size:11px;">{{ $v->formatted_duration }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
            
            @if($enrollment)
                <div style="padding-top:16px;border-top:1px solid var(--line);">
                    <div style="font-weight:700;margin-bottom:8px;">Overall Progress</div>
                    <div style="height:8px;background:var(--line);border-radius:99px;overflow:hidden;margin-bottom:8px;">
                        <div style="height:100%;width:{{ $enrollment->progress_percentage }}%;background:var(--orange);transition:width .3s;"></div>
                    </div>
                    <small class="muted">{{ $enrollment->progress_percentage }}% complete</small>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function() {
        const video = document.getElementById('trainingVideo');
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        const poster = document.getElementById('videoPoster');
        
        if (!video) return;
        
        const videoId = video.dataset.videoId;
        const enrollmentId = video.dataset.enrollmentId;
        
        let lastSaved = 0;
        const saveInterval = 5000; // 5 seconds
        
        // Hide poster on play
        video.addEventListener('play', () => {
            if (poster) poster.style.display = 'none';
        });
        
        // Track progress
        video.addEventListener('timeupdate', () => {
            const watched = Math.floor(video.currentTime);
            const total = Math.floor(video.duration);
            const percentage = total > 0 ? Math.round((watched / total) * 100) : 0;
            
            progressBar.style.width = percentage + '%';
            progressText.textContent = percentage + '% watched';
            
            // Save periodically
            const now = Date.now();
            if (now - lastSaved > saveInterval && enrollmentId) {
                saveProgress(watched, total, percentage);
                lastSaved = now;
            }
        });
        
        // Save on pause/end
        video.addEventListener('pause', () => {
            if (enrollmentId) {
                saveProgress(Math.floor(video.currentTime), Math.floor(video.duration));
            }
        });
        
        video.addEventListener('ended', () => {
            if (enrollmentId) {
                markCompleted();
            }
        });
        
        function saveProgress(watched, total, percentage = null) {
            percentage = percentage ?? (total > 0 ? Math.round((watched / total) * 100) : 0);
            
            fetch('{{ route("training.progress.update", ["video" => ":videoId"]) }}'.replace(':videoId', videoId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    watched_seconds: watched,
                    total_seconds: total,
                    watch_positions: getWatchPositions()
                })
            }).then(r => r.json()).then(data => {
                if (data.course_progress !== undefined) {
                    // Update sidebar progress if needed
                }
            }).catch(console.error);
        }
        
        function getWatchPositions() {
            // Could track specific timestamps user watched
            return [Math.floor(video.currentTime)];
        }
        
        function markCompleted() {
            fetch('{{ route("training.progress.complete", ["video" => ":videoId"]) }}'.replace(':videoId', videoId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            }).then(r => r.json()).then(data => {
                if (data.course_progress !== undefined) {
                    // Reload page to show updated progress
                    setTimeout(() => location.reload(), 500);
                }
            }).catch(console.error);
        }
        
        // Resume from last position
        @if($progress && $progress->watch_positions)
            const lastPos = {{ $progress->watch_positions[0] ?? 0 }};
            if (lastPos > 10) {
                video.addEventListener('loadedmetadata', () => {
                    video.currentTime = lastPos;
                }, { once: true });
            }
        @endif
    })();
</script>
@endsection