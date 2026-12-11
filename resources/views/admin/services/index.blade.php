@extends('dashboard.layout')

@section('title', 'Services')
@section('page-title', 'Services')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Catalog</span>
            <h2>Services</h2>
            <p>Manage all services offered.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ Add Service</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="search" name="search" placeholder="Search services..." value="{{ request('search') }}">
            <select name="category_id">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="type">
                <option value="">All Types</option>
                <option value="repair" {{ request('type') === 'repair' ? 'selected' : '' }}>Repair</option>
                <option value="installation" {{ request('type') === 'installation' ? 'selected' : '' }}>Installation</option>
                <option value="diagnosis" {{ request('type') === 'diagnosis' ? 'selected' : '' }}>Diagnosis</option>
                <option value="training" {{ request('type') === 'training' ? 'selected' : '' }}>Training</option>
                <option value="maintenance" {{ request('type') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
            <select name="is_active">
                <option value="">All Status</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>

        @if($services->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No services found.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Appointment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $service)
                            <tr>
                                <td>
                                    @if($service->thumbnail)
                                        <img src="{{ asset($service->thumbnail) }}" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:6px;margin-right:8px;vertical-align:middle;">
                                    @endif
                                    <strong>{{ $service->name }}</strong>
                                </td>
                                <td class="muted">{{ $service->category->name ?? '—' }}</td>
                                <td>
                                    <span class="badge badge-{{ badge_class($service->type) }}" style="font-size:11px;">{{ ucfirst($service->type) }}</span>
                                </td>
                                <td>GH₵ {{ number_format($service->price, 2) }}</td>
                                <td class="muted">{{ $service->duration ?? '—' }}</td>
                                <td>
                                    <span class="badge badge-{{ $service->requires_appointment ? 'paid' : 'cancelled' }}" style="font-size:11px;">
                                        {{ $service->requires_appointment ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $service->is_active ? 'paid' : 'cancelled' }}">
                                        {{ $service->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    @if($service->is_featured)
                                        <span class="badge badge-paid" style="font-size:10px;margin-left:4px;">Featured</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);border-radius: 0px;width:50px;padding: 5px;">Edit</a>
                                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" style="display:inline;border:none;background:transparent;box-shadow:none;" onsubmit="return confirm('Delete this service?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline btn-sm" style="color:var(--danger);border-color:var(--danger);border-radius: 0px;margin-top: 5px;padding: 5px;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $services->links() }}
        @endif
    </div>
@endsection