@extends('dashboard.layout')

@section('title', 'Training Courses')
@section('page-title', 'Training Courses')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Training</span>
            <h2>Training Courses</h2>
            <p>Manage repair training courses.</p>
        </div>
        <a href="{{ route('admin.training.courses.create') }}" class="btn btn-primary">+ Add Course</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="search" name="search" placeholder="Search courses..." value="{{ request('search') }}">
            <select name="category_id">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="level">
                <option value="">All Levels</option>
                <option value="beginner" {{ request('level') === 'beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ request('level') === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="advanced" {{ request('level') === 'advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
            <select name="is_published">
                <option value="">All Status</option>
                <option value="1" {{ request('is_published') === '1' ? 'selected' : '' }}>Published</option>
                <option value="0" {{ request('is_published') === '0' ? 'selected' : '' }}>Draft</option>
            </select>
            <select name="is_free">
                <option value="">All Pricing</option>
                <option value="1" {{ request('is_free') === '1' ? 'selected' : '' }}>Free</option>
                <option value="0" {{ request('is_free') === '0' ? 'selected' : '' }}>Paid</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>

        @if($courses->isEmpty())
            <p class="muted" style="text-align:center;padding:40px;">No courses found.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Category</th>
                            <th>Level</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Modules</th>
                            <th>Enrollments</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                            <tr>
                                <td>
                                    @if($course->thumbnail)
                                        <img src="{{ asset($course->thumbnail) }}" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:6px;margin-right:8px;vertical-align:middle;">
                                    @endif
                                    <strong>{{ $course->title }}</strong>
                                </td>
                                <td class="muted">{{ $course->category->name ?? '—' }}</td>
                                <td>
                                    <span class="badge badge-{{ badge_class($course->level) }}" style="font-size:11px;">{{ ucfirst($course->level) }}</span>
                                </td>
                                <td>
                                    @if($course->is_free)
                                        <span class="badge badge-paid">FREE</span>
                                    @else
                                        GH₵ {{ number_format($course->price, 2) }}
                                    @endif
                                </td>
                                <td class="muted">{{ floor($course->total_duration / 60) }} min</td>
                                <td>{{ $course->modules_count }}</td>
                                <td>{{ $course->enrollments_count }}</td>
                                <td>
                                    <span class="badge badge-{{ $course->is_published ? 'paid' : 'pending' }}">
                                        {{ $course->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                    @if($course->is_free)
                                        <span class="badge badge-paid" style="font-size:10px;margin-left:4px;">Free</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.training.courses.modules.index', $course) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);" title="Manage Modules">Modules</a>
                                    <a href="{{ route('admin.training.courses.edit', $course) }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);margin-left:4px;border-radius: 0px;width:50px;padding: 5px;">Edit</a>
                                    <form method="POST" action="{{ route('admin.training.courses.destroy', $course) }}" style="display:inline;" onsubmit="return confirm('Delete this course?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline btn-sm" style="color:var(--danger);border-color:var(--danger);margin-left:4px;border-radius: 0px;margin-top: 5px;padding: 5px;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $courses->links() }}
        @endif
    </div>
@endsection