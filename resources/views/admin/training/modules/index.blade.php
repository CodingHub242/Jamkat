@extends('dashboard.layout')

@section('title', 'Modules - ' . $course->title)
@section('page-title', 'Modules')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ $course->title }}</span>
            <h2>Modules</h2>
            <p>Organize course content into modules.</p>
        </div>
        <a href="{{ route('admin.training.courses.modules.create', $course) }}" class="btn btn-primary">+ Add Module</a>
    </div>

    <div class="panel">
        @if($modules->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No modules yet.</p>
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
                        @foreach($modules as $module)
                            <tr>
                                <td><strong>{{ $module->sort_order }}</strong></td>
                                <td>
                                    <strong>{{ $module->title }}</strong>
                                    @if($module->description)
                                        <br><small class="muted">{{ $module->description }}</small>
                                    @endif
                                </td>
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
                                    <form method="POST" action="{{ route('admin.training.courses.modules.destroy', [$course, $module]) }}" style="display:inline;" onsubmit="return confirm('Delete this module?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline btn-sm" style="color:var(--danger);border-color:var(--danger);margin-left:4px;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection