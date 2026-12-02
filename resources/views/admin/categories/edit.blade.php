@extends('dashboard.layout')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')
    <div class="panel" style="max-width:700px;">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="form-grid">
                <div class="field full">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ $category->name }}" required>
                </div>

                <div class="field full">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" value="{{ $category->slug }}">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3">{{ $category->description }}</textarea>
                </div>

                <div class="field">
                    <label>Icon</label>
                    <input type="text" name="icon" value="{{ $category->icon }}" maxlength="10">
                </div>

                <div class="field">
                    <label>Parent Category</label>
                    <select name="parent_id">
                        <option value="">None (Root)</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0">
                </div>

                <div class="field full">
                    <label>Current Image</label>
                    @if($category->image)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset($category->image) }}" alt="" style="max-height:100px;border-radius:8px;">
                        </div>
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:var(--danger);">
                            <input type="checkbox" name="remove_image" value="1"> Remove image
                        </label>
                    @else
                        <p class="muted">No image uploaded</p>
                    @endif
                </div>

                <div class="field full">
                    <label>New Image</label>
                    <input type="file" name="image" accept="image/*">
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }}> Active
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Category</button>
            </div>
        </form>
    </div>
@endsection