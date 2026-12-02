@extends('dashboard.layout')

@section('title', 'Videos - ' . $module->title)
@section('page-title', 'Videos')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ $course->title }} / {{ $module->title }}</span>
            <h2>Videos</h2>
            <p>Manage video lessons for this module.</p>
        </div>
        <a href="{{ route('admin.training.modules.videos.create', [$course, $module]) }}" class="btn btn-primary">+ Add Video</a>
    </div>

    <div class="panel">
        @if($videos->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No videos yet.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Video</th>
                            <th>Duration</th>
                            <th>Free Preview</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($videos as $video)
                            <tr>
                                <td><strong>{{ $video->sort_order }}</strong></td>
                                <td>
                                    <strong>{{ $video->title }}</strong>
                                    @if($video->description)
                                        <br><small class="muted">{{ $video->description }}</small>
                                    @endif
                                </td>
                                <td class="muted">{{ $video->formatted_duration }}</td>
                                <td>
                                    <span class="badge badge-{{ $video->is_free_preview ? 'paid' : 'cancelled' }}" style="font-size:11px;">
                                        {{ $video->is_free_preview ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.training.modules.videos.edit', [$course, $module, $video]) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Edit</a>
                                    <form method="POST" action="{{ route('admin.training.modules.videos.destroy', [$course, $module, $video]) }}" style="display:inline;" onsubmit="return confirm('Delete this video?')">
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