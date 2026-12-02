@extends('dashboard.layout')

@section('title', 'Edit Video')
@section('page-title', 'Edit Video')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ $course->title }} / {{ $module->title }}</span>
            <h2>Edit Video</h2>
        </div>
        <a href="{{ route('admin.training.modules.videos.index', [$course, $module]) }}" class="btn btn-outline" style="color:var(--ink);border-color:var(--line);">Back</a>
    </div>

    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.training.modules.videos.update', [$course, $module, $video]) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="form-grid">
                <div class="field full">
                    <label>Video Title</label>
                    <input type="text" name="title" value="{{ $video->title }}" required>
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3">{{ $video->description }}</textarea>
                </div>

                <div class="field full">
                    <label>Video URL</label>
                    <input type="url" name="video_url" value="{{ $video->video_url }}" required>
                </div>

                <div class="field full">
                    <label>Current Thumbnail</label>
                    @if($video->thumbnail)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset($video->thumbnail) }}" alt="" style="max-height:150px;border-radius:8px;">
                        </div>
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:var(--danger);">
                            <input type="checkbox" name="remove_thumbnail" value="1"> Remove thumbnail
                        </label>
                    @else
                        <p class="muted">No thumbnail</p>
                    @endif
                </div>

                <div class="field full">
                    <label>New Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>

                <div class="field">
                    <label>Duration (seconds)</label>
                    <input type="number" name="duration_seconds" value="{{ $video->duration_seconds }}" min="0">
                </div>

                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $video->sort_order }}" min="0">
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_free_preview" value="1" {{ $video->is_free_preview ? 'checked' : '' }}> Free Preview (accessible without payment)
                    </label>
                </div>

                <div class="field full">
                    <label>Resources (JSON Array)</label>
                    <textarea name="resources" rows="3">{{ $video->resources ? json_encode($video->resources, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.training.modules.videos.index', [$course, $module]) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Video</button>
            </div>
        </form>
    </div>
@endsection