@extends('dashboard.layout')

@section('title', 'Edit Module')
@section('page-title', 'Edit Module')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ $course->title }}</span>
            <h2>Edit Module</h2>
        </div>
        <a href="{{ route('admin.training.courses.modules.index', $course) }}" class="btn btn-outline" style="color:var(--ink);border-color:var(--line);">Back</a>
    </div>

    <div class="panel" style="max-width:700px;">
        <form method="POST" action="{{ route('admin.training.courses.modules.update', [$course, $module]) }}">
            @csrf @method('PUT')
            
            <div class="form-grid">
                <div class="field full">
                    <label>Module Title</label>
                    <input type="text" name="title" value="{{ $module->title }}" required>
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3">{{ $module->description }}</textarea>
                </div>

                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $module->sort_order }}" min="0">
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_free_preview" value="1" {{ $module->is_free_preview ? 'checked' : '' }}> Free Preview (accessible without payment)
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.training.courses.modules.index', $course) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Module</button>
            </div>
        </form>
    </div>
@endsection