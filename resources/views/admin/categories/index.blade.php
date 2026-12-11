@extends('dashboard.layout')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Catalog</span>
            <h2>Categories</h2>
            <p>Organize products, services, and training courses.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Add Category</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="search" name="search" placeholder="Search categories..." value="{{ request('search') }}">
            <select name="is_active">
                <option value="">All Status</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>

        @if($categories->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No categories found.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Parent</th>
                            <th>Products</th>
                            <th>Services</th>
                            <th>Courses</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                    @if($category->icon)
                                        <span style="margin-left:8px;">{{ $category->icon }}</span>
                                    @endif
                                    @if($category->slug)
                                        <br><small class="muted">{{ $category->slug }}</small>
                                    @endif
                                </td>
                                <td class="muted">{{ $category->parent->name ?? '—' }}</td>
                                <td>{{ $category->products_count }}</td>
                                <td>{{ $category->services_count }}</td>
                                <td>{{ $category->training_courses_count }}</td>
                                <td>
                                    <span class="badge badge-{{ $category->is_active ? 'paid' : 'cancelled' }}">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);border-radius: 0px;width:50px;padding: 5px;">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display:inline;" onsubmit="return confirm('Delete this category?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline btn-sm" style="color:var(--danger);border-color:var(--danger);border-radius: 0px;margin-top: 5px;padding: 5px;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $categories->links() }}
        @endif
    </div>
@endsection