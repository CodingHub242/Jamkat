<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request)
    {
        $query = Service::with('category')
            ->withCount('orderItems');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->has('is_featured')) {
            $query->where('is_featured', $request->boolean('is_featured'));
        }

        $services = $query->orderBy('sort_order')->paginate(20)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.services.index', compact('services', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:repair,installation,diagnosis,training,maintenance',
            'requires_appointment' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'images.*' => 'nullable|image|max:2048',
            'thumbnail' => 'nullable|image|max:2048',
            'included_items' => 'nullable|array',
            'requirements' => 'nullable|array',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $this->storePublicFile($request->file('thumbnail'), 'services');
        }

        if ($request->hasFile('images')) {
            $validated['images'] = $this->storePublicFiles($request->file('images'), 'services');
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function show(Service $service)
    {
        $service->load('category', 'orderItems.order');
        return view('admin.services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:repair,installation,diagnosis,training,maintenance',
            'requires_appointment' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'images.*' => 'nullable|image|max:2048',
            'thumbnail' => 'nullable|image|max:2048',
            'included_items' => 'nullable|array',
            'requirements' => 'nullable|array',
            'sort_order' => 'nullable|integer|min:0',
            'remove_images' => 'nullable|array',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Handle thumbnail
        if ($request->hasFile('thumbnail')) {
            if ($service->thumbnail) {
                $this->deletePublicFile($service->thumbnail);
            }
            $validated['thumbnail'] = $this->storePublicFile($request->file('thumbnail'), 'services');
        }

        // Handle images
        $currentImages = $service->images ?? [];
        
        if ($request->has('remove_images')) {
            foreach ($request->remove_images as $img) {
                if (($key = array_search($img, $currentImages)) !== false) {
                    $this->deletePublicFile($img);
                    unset($currentImages[$key]);
                }
            }
            $currentImages = array_values($currentImages);
        }

        if ($request->hasFile('images')) {
            $newImages = $this->storePublicFiles($request->file('images'), 'services');
            $currentImages = array_merge($currentImages, $newImages);
        }

        $validated['images'] = $currentImages;

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        if ($service->thumbnail) {
            $this->deletePublicFile($service->thumbnail);
        }

        if ($service->images) {
            $this->deletePublicFiles($service->images);
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }
}