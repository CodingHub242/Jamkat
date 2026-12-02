@extends('dashboard.layout')

@section('title', 'Create Training Course')
@section('page-title', 'New Training Course')

@section('content')
    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.training.courses.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-grid">
                <div class="field full">
                    <label>Title</label>
                    <input type="text" name="title" required placeholder="e.g., iPhone Screen Repair Masterclass">
                </div>

                <div class="field full">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" placeholder="auto-generated from title">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="4" placeholder="Full course description..."></textarea>
                </div>

                <div class="field full">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>

                <div class="field">
                    <label>Price (GH₵)</label>
                    <input type="number" step="0.01" name="price" min="0" placeholder="0.00" id="priceInput">
                </div>

                <div class="field">
                    <label>Level</label>
                    <select name="level" required>
                        <option value="beginner" selected>Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>

                <div class="field">
                    <label>Duration (minutes)</label>
                    <input type="number" name="duration_minutes" value="0" min="0" placeholder="Auto-calculated from videos">
                </div>

                <div class="field">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field full">
                    <label>Prerequisites (JSON Array)</label>
                    <textarea name="prerequisites" rows="2" placeholder='["Basic phone knowledge", "Tools: screwdriver, spudger"]'></textarea>
                </div>

                <div class="field full">
                    <label>Learning Outcomes (JSON Array)</label>
                    <textarea name="learning_outcomes" rows="3" placeholder='["Replace iPhone screens confidently", "Diagnose common display issues", "Apply adhesive correctly"]'></textarea>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_published" value="1"> Published
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_free" value="1" id="isFreeCheckbox"> Free Course
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.training.courses.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Course</button>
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