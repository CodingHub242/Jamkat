<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingVideo;
use App\Models\TrainingModule;
use App\Models\TrainingCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrainingVideoController extends Controller
{
    use HandlesPublicUploads;

    public function index(TrainingCourse $course, TrainingModule $module)
    {
        $videos = $module->videos()->orderBy('sort_order')->get();
        return view('admin.training.videos.index', compact('course', 'module', 'videos'));
    }

    public function create(TrainingCourse $course, TrainingModule $module)
    {
        return view('admin.training.videos.create', compact('course', 'module'));
    }

    public function store(Request $request, TrainingCourse $course, TrainingModule $module)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'required|url',
            'thumbnail' => 'nullable|image|max:2048',
            'duration_seconds' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_free_preview' => 'boolean',
            'resources' => 'nullable|array',
        ]);

        $validated['module_id'] = $module->id;
        $validated['sort_order'] = $validated['sort_order'] ?? $module->videos()->max('sort_order') + 1;

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $this->storePublicFile($request->file('thumbnail'), 'training');
        }

        TrainingVideo::create($validated);

        return redirect()->route('admin.training.modules.videos.index', [$course, $module])
            ->with('success', 'Video created successfully.');
    }

    public function show(TrainingCourse $course, TrainingModule $module, TrainingVideo $video)
    {
        return view('admin.training.videos.show', compact('course', 'module', 'video'));
    }

    public function edit(TrainingCourse $course, TrainingModule $module, TrainingVideo $video)
    {
        return view('admin.training.videos.edit', compact('course', 'module', 'video'));
    }

    public function update(Request $request, TrainingCourse $course, TrainingModule $module, TrainingVideo $video)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'required|url',
            'thumbnail' => 'nullable|image|max:2048',
            'duration_seconds' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_free_preview' => 'boolean',
            'resources' => 'nullable|array',
            'remove_thumbnail' => 'nullable|boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail) {
                $this->deletePublicFile($video->thumbnail);
            }
            $validated['thumbnail'] = $this->storePublicFile($request->file('thumbnail'), 'training');
        } elseif ($request->boolean('remove_thumbnail')) {
            if ($video->thumbnail) {
                $this->deletePublicFile($video->thumbnail);
            }
            $validated['thumbnail'] = null;
        }

        $video->update($validated);

        return redirect()->route('admin.training.modules.videos.index', [$course, $module])
            ->with('success', 'Video updated successfully.');
    }

    public function destroy(TrainingCourse $course, TrainingModule $module, TrainingVideo $video)
    {
        if ($video->thumbnail) {
            $this->deletePublicFile($video->thumbnail);
        }

        $video->delete();

        return redirect()->route('admin.training.modules.videos.index', [$course, $module])
            ->with('success', 'Video deleted successfully.');
    }

    public function reorder(Request $request, TrainingCourse $course, TrainingModule $module)
    {
        $request->validate([
            'videos' => 'required|array',
            'videos.*.id' => 'required|exists:training_videos,id',
            'videos.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->videos as $videoData) {
            TrainingVideo::where('id', $videoData['id'])
                ->where('module_id', $module->id)
                ->update(['sort_order' => $videoData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}