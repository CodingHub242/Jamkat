<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingCourse;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrainingCourseController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request)
    {
        $query = TrainingCourse::with('category')
            ->withCount(['modules', 'enrollments']);

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->level) {
            $query->where('level', $request->level);
        }

        if ($request->has('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
        }

        if ($request->has('is_free')) {
            $query->where('is_free', $request->boolean('is_free'));
        }

        $courses = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.training.courses.index', compact('courses', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.training.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:training_courses,slug',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:2048',
            'price' => 'nullable|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'duration_minutes' => 'nullable|integer|min:0',
            'is_published' => 'boolean',
            'is_free' => 'boolean',
            'prerequisites' => 'nullable|array',
            'learning_outcomes' => 'nullable|array',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $this->storePublicFile($request->file('thumbnail'), 'training');
        }

        if ($validated['is_free']) {
            $validated['price'] = 0;
        }

        TrainingCourse::create($validated);

        return redirect()->route('admin.training.courses.index')
            ->with('success', 'Training course created successfully.');
    }

    public function show(TrainingCourse $course)
    {
        $course->load('category', 'modules.videos', 'enrollments.user');
        return view('admin.training.courses.show', compact('course'));
    }

    public function edit(TrainingCourse $course)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.training.courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, TrainingCourse $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:training_courses,slug,' . $course->id,
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:2048',
            'price' => 'nullable|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'duration_minutes' => 'nullable|integer|min:0',
            'is_published' => 'boolean',
            'is_free' => 'boolean',
            'prerequisites' => 'nullable|array',
            'learning_outcomes' => 'nullable|array',
            'category_id' => 'nullable|exists:categories,id',
            'remove_thumbnail' => 'nullable|boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                $this->deletePublicFile($course->thumbnail);
            }
            $validated['thumbnail'] = $this->storePublicFile($request->file('thumbnail'), 'training');
        } elseif ($request->boolean('remove_thumbnail')) {
            if ($course->thumbnail) {
                $this->deletePublicFile($course->thumbnail);
            }
            $validated['thumbnail'] = null;
        }

        if ($validated['is_free']) {
            $validated['price'] = 0;
        }

        $course->update($validated);

        return redirect()->route('admin.training.courses.index')
            ->with('success', 'Training course updated successfully.');
    }

    public function destroy(TrainingCourse $course)
    {
        if ($course->thumbnail) {
            $this->deletePublicFile($course->thumbnail);
        }

        $course->delete();

        return redirect()->route('admin.training.courses.index')
            ->with('success', 'Training course deleted successfully.');
    }
}