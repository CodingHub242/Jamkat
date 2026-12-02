@extends('dashboard.layout')

@section('title', 'Create Video')
@section('page-title', 'New Video')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ $course->title }} / {{ $module->title }}</span>
            <h2>New Video</h2>
        </div>
        <a href="{{ route('admin.training.modules.videos.index', [$course, $module]) }}" class="btn btn-outline" style="color:var(--ink);border-color:var(--line);">Back</a>
    </div>

    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.training.modules.videos.store', [$course, $module]) }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-grid">
                <div class="field full">
                    <label>Video Title</label>
                    <input type="text" name="title" required placeholder="e.g., Removing the Broken Screen">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="What does this video cover?"></textarea>
                </div>

                <div class="field full">
                    <label>Video URL</label>
                    <input type="url" name="video_url" required placeholder="https://example.com/video.mp4">
                    <small class="muted">Direct link to MP4, YouTube, Vimeo, or cloud storage URL</small>
                </div>

                <div class="field full">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>

                <div class="field">
                    <label>Duration (seconds)</label>
                    <input type="number" name="duration_seconds" value="0" min="0" placeholder="Auto-detected if possible">
                </div>

                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $module->videos()->max('sort_order') + 1 }}" min="0">
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_free_preview" value="1"> Free Preview (accessible without payment)
                    </label>
                </div>

                <div class="field full">
                    <label>Resources (JSON Array)</label>
                    <textarea name="resources" rows="3" placeholder='[{"name": "PDF Guide", "url": "https://example.com/guide.pdf"}, {"name": "Parts List", "url": "https://example.com/parts.pdf"}]'></textarea>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.training.modules.videos.index', [$course, $module]) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Video</button>
            </div>
        </form>
    </div>
@endsection