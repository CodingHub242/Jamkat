@extends('dashboard.layout')

@section('title', 'Create Module')
@section('page-title', 'New Module')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ $course->title }}</span>
            <h2>New Module</h2>
        </div>
        <a href="{{ route('admin.training.courses.modules.index', $course) }}" class="btn btn-outline" style="color:var(--ink);border-color:var(--line);">Back</a>
    </div>

    <div class="panel" style="max-width:700px;">
        <form method="POST" action="{{ route('admin.training.courses.modules.store', $course) }}">
            @csrf
            
            <div class="form-grid">
                <div class="field full">
                    <label>Module Title</label>
                    <input type="text" name="title" required placeholder="e.g., Module 1: Screen Replacement Basics">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="What will students learn in this module?"></textarea>
                </div>

                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $course->modules()->max('sort_order') + 1 }}" min="0">
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_free_preview" value="1"> Free Preview (accessible without payment)
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.training.courses.modules.index', $course) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Module</button>
            </div>
        </form>
    </div>
@endsection