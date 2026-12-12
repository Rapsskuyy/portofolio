<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesOptimizedImages;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\PublicSitePublisher;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    use HandlesOptimizedImages;

    public function __construct(private readonly PublicSitePublisher $publisher) {}

    public function index()
    {
        $projects = Project::orderBy('order')->orderBy('id', 'asc')->get();

        return view('admin.projects', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_id' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_id' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120|dimensions:max_width=6000,max_height=6000',
            'image_url' => 'nullable|string|max:500',
            'project_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_visible' => 'nullable|boolean',
        ]);

        $diskName = $this->resolveStorageDisk();

        if ($request->hasFile('image')) {
            $validated['image_url'] = $this->storeOptimizedImage(
                $request->file('image'),
                'projects',
                'project',
                $diskName,
                'Project image',
            );
        }

        $validated['is_visible'] = $request->boolean('is_visible', true);
        $validated['order'] = $validated['order'] ?? 0;

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', $this->publisher->markUnpublished());
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_id' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_id' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120|dimensions:max_width=6000,max_height=6000',
            'image_url' => 'nullable|string|max:500',
            'project_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_visible' => 'nullable|boolean',
        ]);

        $diskName = $this->resolveStorageDisk();

        if ($request->hasFile('image')) {
            $newImageUrl = $this->storeOptimizedImage(
                $request->file('image'),
                'projects',
                'project',
                $diskName,
                'Project image',
            );
            $this->cleanupOldImage($project->image_url, 'projects', $diskName, 'Existing project image');
            $validated['image_url'] = $newImageUrl;
        }

        $validated['is_visible'] = $request->boolean('is_visible');
        $validated['order'] = $validated['order'] ?? 0;

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', $this->publisher->markUnpublished());
    }

    public function destroy(Project $project)
    {
        $diskName = $this->resolveStorageDisk();
        $this->cleanupOldImage($project->image_url, 'projects', $diskName, 'Existing project image');

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', $this->publisher->markUnpublished());
    }
}
