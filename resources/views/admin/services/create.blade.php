@extends('dashboard.layout')

@section('title', 'Create Service')
@section('page-title', 'New Service')

@section('content')
    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-grid">
                <div class="field full">
                    <label>Name</label>
                    <input type="text" name="name" required placeholder="e.g., Phone Screen Replacement">
                </div>

                <div class="field full">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" placeholder="auto-generated from name">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Full description..."></textarea>
                </div>

                <div class="field full">
                    <label>Short Description</label>
                    <textarea name="short_description" rows="2" placeholder="Brief summary for listings..."></textarea>
                </div>

                <div class="field">
                    <label>Price (GH₵)</label>
                    <input type="number" step="0.01" name="price" required min="0" placeholder="0.00">
                </div>

                <div class="field">
                    <label>Duration</label>
                    <input type="text" name="duration" placeholder="e.g., 30 minutes, 2 hours">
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

                <div class="field">
                    <label>Service Type</label>
                    <select name="type" required>
                        <option value="repair">Repair</option>
                        <option value="installation">Installation</option>
                        <option value="diagnosis">Diagnosis</option>
                        <option value="training">Training</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="field full">
                    <label>Included Items (JSON)</label>
                    <textarea name="included_items" rows="2" placeholder='["Screen replacement", "Warranty"]'></textarea>
                </div>

                <div class="field full">
                    <label>Requirements (JSON)</label>
                    <textarea name="requirements" rows="2" placeholder='["Device must be powered on"]'></textarea>
                </div>

                <div class="field full">
                    <label>Images</label>
                    <input type="file" name="images[]" accept="image/*" multiple>
                </div>

                <div class="field full">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>

                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="0" min="0">
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="requires_appointment" value="1" checked> Requires Appointment
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_active" value="1" checked> Active
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_featured" value="1"> Featured
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Service</button>
            </div>
        </form>
    </div>
@endsection