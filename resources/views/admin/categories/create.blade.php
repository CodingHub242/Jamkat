@extends('dashboard.layout')

@section('title', 'Create Category')
@section('page-title', 'New Category')

@section('content')
    <div class="panel" style="max-width:700px;">
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-grid">
                <div class="field full">
                    <label>Name</label>
                    <input type="text" name="name" required placeholder="e.g., Phone Accessories">
                </div>

                <div class="field full">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" placeholder="auto-generated from name">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Category description..."></textarea>
                </div>

                <div class="field">
                    <label>Icon</label>
                    <input type="text" name="icon" maxlength="10" placeholder="e.g., ⌁">
                </div>

                <div class="field">
                    <label>Parent Category</label>
                    <select name="parent_id">
                        <option value="">None (Root)</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="0" min="0">
                </div>

                <div class="field full">
                    <label>Image</label>
                    <input type="file" name="image" accept="image/*">
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_active" value="1" checked> Active
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Category</button>
            </div>
        </form>
    </div>
@endsection