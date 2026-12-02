@extends('dashboard.layout')

@section('title', 'Edit Service')
@section('page-title', 'Edit Service')

@section('content')
    <div class="panel" style="max-width:900px;">
        <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="form-grid">
                <div class="field full">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ $service->name }}" required>
                </div>

                <div class="field full">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" value="{{ $service->slug }}">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description" rows="3">{{ $service->description }}</textarea>
                </div>

                <div class="field full">
                    <label>Short Description</label>
                    <textarea name="short_description" rows="2">{{ $service->short_description }}</textarea>
                </div>

                <div class="field">
                    <label>Price (GH₵)</label>
                    <input type="number" step="0.01" name="price" value="{{ $service->price }}" required min="0">
                </div>

                <div class="field">
                    <label>Duration</label>
                    <input type="text" name="duration" value="{{ $service->duration }}">
                </div>

                <div class="field">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $service->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Service Type</label>
                    <select name="type" required>
                        <option value="repair" {{ $service->type === 'repair' ? 'selected' : '' }}>Repair</option>
                        <option value="installation" {{ $service->type === 'installation' ? 'selected' : '' }}>Installation</option>
                        <option value="diagnosis" {{ $service->type === 'diagnosis' ? 'selected' : '' }}>Diagnosis</option>
                        <option value="training" {{ $service->type === 'training' ? 'selected' : '' }}>Training</option>
                        <option value="maintenance" {{ $service->type === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div class="field full">
                    <label>Included Items (JSON)</label>
                    <textarea name="included_items" rows="2">{{ $service->included_items ? json_encode($service->included_items, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>

                <div class="field full">
                    <label>Requirements (JSON)</label>
                    <textarea name="requirements" rows="2">{{ $service->requirements ? json_encode($service->requirements, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>

                <div class="field full">
                    <label>Current Images</label>
                    @if($service->images && count($service->images))
                        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
                            @foreach($service->images as $img)
                                <div style="position:relative;width:80px;height:80px;">
                                    <img src="{{ asset($img) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:6px;">
                                    <label style="position:absolute;top:-8px;right:-8px;background:var(--danger);color:#fff;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;font-size:10px;cursor:pointer;">
                                        <input type="checkbox" name="remove_images[]" value="{{ $img }}" style="display:none;"> ✕
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="muted">No images</p>
                    @endif
                </div>

                <div class="field full">
                    <label>Add More Images</label>
                    <input type="file" name="images[]" accept="image/*" multiple>
                </div>

                <div class="field full">
                    <label>Current Thumbnail</label>
                    @if($service->thumbnail)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset($service->thumbnail) }}" alt="" style="max-height:100px;border-radius:8px;">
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
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $service->sort_order }}" min="0">
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="requires_appointment" value="1" {{ $service->requires_appointment ? 'checked' : '' }}> Requires Appointment
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}> Active
                    </label>
                </div>

                <div class="field full">
                    <label>
                        <input type="checkbox" name="is_featured" value="1" {{ $service->is_featured ? 'checked' : '' }}> Featured
                    </label>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Service</button>
            </div>
        </form>
    </div>
@endsection