@extends('dashboard.layout')

@section('title', 'Edit Training Course')
@section('page-title', 'Edit Training Course')

@section('content')
    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.training.courses.update', $course) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="form-grid">
                <div class="field full">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ $course->title }}" required>
                </div>

                <div class="field full">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" value="{{ $course->slug }}">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="4">{{ $course->description }}</textarea>
                </div>

                <div class="field full">
                    <label>Current Thumbnail</label>
                    @if($course->thumbnail)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset($course->thumbnail) }}" alt="" style="max-height:150px;border-radius:8px;">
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
                    <label>Price (GH₵)</label>
                    <input type="number" step="0.01" name="price" value="{{ $course->price }}" min="0" id="priceInput">
                </div>

                <div class="field">
                    <label>Level</label>
                    <select name="level" required>
                        <option value="beginner" {{ $course->level === 'beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="intermediate" {{ $course->level === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="advanced" {{ $course->level === 'advanced' ? 'selected' : '' }}>Advanced</option>
                    </select>
                </div>

                <div class="field">
                    <label>Duration (minutes)</label>
                    <input type="number" name="duration_minutes" value="{{ $course->duration_minutes }}" min="0" placeholder="Auto-calculated from videos">
                </div>

                <div class="field">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $course->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field full">
                    <label>Prerequisites (JSON Array)</label>
                    <textarea name="prerequisites" rows="2">{{ $course->prerequisites ? json_encode($course->prerequisites, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>

                <div class="field full">
                    <label>Learning Outcomes (JSON Array)</label>
                    <textarea name="learning_outcomes" rows="3">{{ $course->learning_outcomes ? json_encode($course->learning_outcomes, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_published" value="1" {{ $course->is_published ? 'checked' : '' }}> Published
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_free" value="1" {{ $course->is_free ? 'checked' : '' }} id="isFreeCheckbox"> Free Course
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.training.courses.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Course</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
document.getElementById('isFreeCheckbox').addEventListener('change', function() {
    const priceInput = document.getElementById('priceInput');
    if (this.checked) {
        priceInput.value = 0;
        priceInput.disabled = true;
    } else {
        priceInput.disabled = false;
    }
});
</script>
@endpush