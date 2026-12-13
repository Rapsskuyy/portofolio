<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesOptimizedImages;
use App\Models\CodingProject;
use App\Services\PublicSitePublisher;
use Illuminate\Http\Request;

class CodingProjectController extends Controller
{
    use HandlesOptimizedImages;

    public function __construct(private readonly PublicSitePublisher $publisher) {}

    /**
     * Admin: List all coding projects
     */
    public function index(Request $request)
    {
        $projects = CodingProject::orderBy('order')->orderBy('year', 'desc')->get();
        return view('admin.coding_projects', compact('projects'));
    }

    /**
     * Admin: Store new coding project
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'title_id' => 'nullable|string|max:200',
            'description' => 'required|string',
            'description_id' => 'nullable|string',
            'image_url' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120|dimensions:max_width=6000,max_height=6000',
            'demo_url' => 'nullable|url|max:500',
            'github_url' => 'nullable|url|max:500',
            'technologies' => 'nullable|string',
            'category' => 'required|string|max:50',
            'category_id' => 'nullable|string|max:50',
            'type' => 'required|string|in:school,internship,personal',
            'year' => 'nullable|integer|min:2020|max:2030',
            'order' => 'nullable|integer|min:0',
            'architecture_diagram' => 'nullable|string',
            'architecture_diagram_id' => 'nullable|string',
            'database_schema' => 'nullable|string',
            'code_snippet' => 'nullable|string',
        ]);

        $validated['order'] = (int) ($validated['order'] ?? 0);

        if ($request->hasFile('image_file')) {
            $validated['image_url'] = $this->storeOptimizedImage(
                $request->file('image_file'),
                'coding-projects',
                'coding_project',
                $this->resolveStorageDisk(),
                'Coding project image',
            );
        }

        if (!empty($validated['technologies'])) {
            $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
        }

        CodingProject::create($validated);

        return back()->with('success', $this->publisher->markUnpublished());
    }

    /**
     * Admin: Update coding project
     */
    public function update(Request $request, CodingProject $codingProject)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'title_id' => 'nullable|string|max:200',
            'description' => 'required|string',
            'description_id' => 'nullable|string',
            'image_url' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120|dimensions:max_width=6000,max_height=6000',
            'demo_url' => 'nullable|url|max:500',
            'github_url' => 'nullable|url|max:500',
            'technologies' => 'nullable|string',
            'category' => 'required|string|max:50',
            'category_id' => 'nullable|string|max:50',
            'type' => 'required|string|in:school,internship,personal',
            'year' => 'nullable|integer|min:2020|max:2030',
            'order' => 'nullable|integer|min:0',
            'architecture_diagram' => 'nullable|string',
            'architecture_diagram_id' => 'nullable|string',
            'database_schema' => 'nullable|string',
            'code_snippet' => 'nullable|string',
        ]);

        $validated['order'] = (int) ($validated['order'] ?? $codingProject->order ?? 0);

        if ($request->hasFile('image_file')) {
            $diskName = $this->resolveStorageDisk();
            $newImageUrl = $this->storeOptimizedImage(
                $request->file('image_file'),
                'coding-projects',
                'coding_project',
                $diskName,
                'Coding project image',
            );
            $this->cleanupOldImage($codingProject->image_url, 'coding-projects', $diskName, 'Existing coding project image');
            $validated['image_url'] = $newImageUrl;
        }

        if (!empty($validated['technologies'])) {
            $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
        }

        $codingProject->update($validated);

        return back()->with('success', $this->publisher->markUnpublished());
    }

    /**
     * Admin: Delete coding project
     */
    public function destroy(Request $request, CodingProject $codingProject)
    {
        $this->cleanupOldImage(
            $codingProject->image_url,
            'coding-projects',
            $this->resolveStorageDisk(),
            'Existing coding project image',
        );
        $codingProject->delete();
        return back()->with('success', $this->publisher->markUnpublished());
    }
}
