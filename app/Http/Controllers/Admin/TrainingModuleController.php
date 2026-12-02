<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingModule;
use App\Models\TrainingCourse;
use Illuminate\Http\Request;

class TrainingModuleController extends Controller
{
    public function index(TrainingCourse $course)
    {
        $modules = $course->modules()->withCount('videos')->orderBy('sort_order')->get();
        return view('admin.training.modules.index', compact('course', 'modules'));
    }

    public function create(TrainingCourse $course)
    {
        return view('admin.training.modules.create', compact('course'));
    }

    public function store(Request $request, TrainingCourse $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_free_preview' => 'boolean',
        ]);

        $validated['course_id'] = $course->id;
        $validated['sort_order'] = $validated['sort_order'] ?? $course->modules()->max('sort_order') + 1;

        TrainingModule::create($validated);

        return redirect()->route('admin.training.courses.modules.index', $course)
            ->with('success', 'Module created successfully.');
    }

    public function show(TrainingCourse $course, TrainingModule $module)
    {
        $module->load('videos');
        return view('admin.training.modules.show', compact('course', 'module'));
    }

    public function edit(TrainingCourse $course, TrainingModule $module)
    {
        return view('admin.training.modules.edit', compact('course', 'module'));
    }

    public function update(Request $request, TrainingCourse $course, TrainingModule $module)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_free_preview' => 'boolean',
        ]);

        $module->update($validated);

        return redirect()->route('admin.training.courses.modules.index', $course)
            ->with('success', 'Module updated successfully.');
    }

    public function destroy(TrainingCourse $course, TrainingModule $module)
    {
        $module->delete();

        return redirect()->route('admin.training.courses.modules.index', $course)
            ->with('success', 'Module deleted successfully.');
    }

    public function reorder(Request $request, TrainingCourse $course)
    {
        $request->validate([
            'modules' => 'required|array',
            'modules.*.id' => 'required|exists:training_modules,id',
            'modules.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->modules as $moduleData) {
            TrainingModule::where('id', $moduleData['id'])
                ->where('course_id', $course->id)
                ->update(['sort_order' => $moduleData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}