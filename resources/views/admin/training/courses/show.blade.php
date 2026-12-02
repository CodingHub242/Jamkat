@extends('dashboard.layout')

@section('title', $course->title)
@section('page-title', $course->title)

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Training</span>
            <h2>{{ $course->title }}</h2>
            <p class="muted">{{ $course->description ?? 'No description' }}</p>
        </div>
        <div style="display:flex;gap:12px;align-items:center;">
            <span class="badge badge-{{ $course->is_published ? 'paid' : 'pending' }}" style="font-size:13px;padding:8px 16px;">
                {{ $course->is_published ? 'Published' : 'Draft' }}
            </span>
            @if($course->is_free)
                <span class="badge badge-paid" style="font-size:13px;padding:8px 16px;">FREE</span>
            @else
                <span style="font-size:16px;font-weight:700;color:var(--orange);">GH₵ {{ number_format($course->price, 2) }}</span>
            @endif
            <a href="{{ route('admin.training.courses.edit', $course) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>

    <div class="dash-grid" style="grid-template-columns: 350px 1fr;">
        <div class="panel">
            <h3 style="margin:0 0 16px;">Course Image</h3>
            @if($course->thumbnail)
                <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}" style="width:100%;height:250px;object-fit:cover;border-radius:12px;">
            @else
                <div style="width:100%;height:250px;background:var(--paper);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--muted);">No thumbnail</div>
            @endif
        </div>

        <div>
            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Details</h3>
                <dl style="font-size:13px;">
                    <dt class="muted">Slug</dt>
                    <dd style="margin:0 0 12px;font-weight:600;">{{ $course->slug }}</dd>
                    
                    <dt class="muted">Category</dt>
                    <dd style="margin:0 0 12px;">{{ $course->category->name ?? '—' }}</dd>
                    
                    <dt class="muted">Level</dt>
                    <dd style="margin:0 0 12px;">
                        <span class="badge badge-{{ badge_class($course->level) }}">{{ ucfirst($course->level) }}</span>
                    </dd>
                    
                    <dt class="muted">Price</dt>
                    <dd style="margin:0 0 12px;">
                        @if($course->is_free)
                            <span class="badge badge-paid">FREE</span>
                        @else
                            <span style="font-weight:700;color:var(--orange);font-size:16px;">GH₵ {{ number_format($course->price, 2) }}</span>
                        @endif
                    </dd>
                    
                    <dt class="muted">Duration</dt>
                    <dd style="margin:0 0 12px;">{{ floor($course->total_duration / 60) }} min ({{ $course->video_count }} videos)</dd>
                    
                    <dt class="muted">Modules</dt>
                    <dd style="margin:0 0 12px;">{{ $course->modules_count }}</dd>
                    
                    <dt class="muted">Enrollments</dt>
                    <dd style="margin:0 0 12px;">{{ $course->enrollments_count }}</dd>
                    
                    <dt class="muted">Status</dt>
                    <dd style="margin:0 0 12px;">
                        <span class="badge badge-{{ $course->is_published ? 'paid' : 'pending' }}">
                            {{ $course->is_published ? 'Published' : 'Draft' }}
                        </span>
                        @if($course->is_free)
                            <span class="badge badge-paid" style="font-size:10px;margin-left:4px;">Free</span>
                        @endif
                    </dd>
                    
                    <dt class="muted">Created</dt>
                    <dd style="margin:0;">{{ $course->created_at->format('M d, Y H:i') }}</dd>
                </dl>
            </div>

            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Prerequisites</h3>
                @if($course->prerequisites && count($course->prerequisites))
                    <ul style="margin:0;padding-left:20px;">
                        @foreach($course->prerequisites as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="muted">No prerequisites specified.</p>
                @endif
            </div>

            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Learning Outcomes</h3>
                @if($course->learning_outcomes && count($course->learning_outcomes))
                    <ul style="margin:0;padding-left:20px;">
                        @foreach($course->learning_outcomes as $outcome)
                            <li>{{ $outcome }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="muted">No learning outcomes specified.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="panel" style="margin-top: 24px;">
        <div class="panel-head" style="justify-content:space-between;">
            <h3>Modules ({{ $course->modules_count }})</h3>
            <a href="{{ route('admin.training.courses.modules.create', $course) }}" class="btn btn-primary btn-sm">+ Add Module</a>
        </div>
        
        @if($course->modules->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No modules yet. <a href="{{ route('admin.training.courses.modules.create', $course) }}">Create the first module</a></p>
        @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Module</th>
                            <th>Videos</th>
                            <th>Duration</th>
                            <th>Free Preview</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($course->modules as $module)
                            <tr>
                                <td><strong>{{ $module->sort_order }}</strong></td>
                                <td><strong>{{ $module->title }}</strong></td>
                                <td>{{ $module->videos_count }}</td>
                                <td class="muted">{{ floor($module->duration / 60) }} min</td>
                                <td>
                                    <span class="badge badge-{{ $module->is_free_preview ? 'paid' : 'cancelled' }}" style="font-size:11px;">
                                        {{ $module->is_free_preview ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.training.courses.modules.videos.index', [$course, $module]) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Videos</a>
                                    <a href="{{ route('admin.training.courses.modules.edit', [$course, $module]) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);margin-left:4px;">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection