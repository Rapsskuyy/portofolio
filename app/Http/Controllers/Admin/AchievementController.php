<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesOptimizedImages;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Services\PublicSitePublisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    use HandlesOptimizedImages;

    public function __construct(private readonly PublicSitePublisher $publisher) {}

    public function index(): View
    {
        $achievements = Achievement::orderBy('order')->orderByDesc('id')->get();

        return view('admin.achievements', compact('achievements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request, true);

        if ($request->hasFile('credential_file')) {
            $validated['credential_url'] = $this->storeUploadedDocument(
                $request->file('credential_file'),
                'achievements',
                'achievement',
                $this->resolveStorageDisk(),
                'Achievement document',
            );
        }

        unset($validated['credential_file']);
        Achievement::create($validated);

        return back()->with('success', $this->publisher->markUnpublished());
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $validated = $this->validatePayload($request, false);

        if ($request->hasFile('credential_file')) {
            $diskName = $this->resolveStorageDisk();
            $newUrl = $this->storeUploadedDocument(
                $request->file('credential_file'),
                'achievements',
                'achievement',
                $diskName,
                'Achievement document',
            );
            $this->cleanupOldImage($achievement->credential_url, 'achievements', $diskName, 'Existing achievement document');
            $validated['credential_url'] = $newUrl;
        }

        unset($validated['credential_file']);
        $achievement->update($validated);

        return back()->with('success', $this->publisher->markUnpublished());
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $this->cleanupOldImage(
            $achievement->credential_url,
            'achievements',
            $this->resolveStorageDisk(),
            'Existing achievement document',
        );
        $achievement->delete();

        return back()->with('success', $this->publisher->markUnpublished());
    }

    /** @return array<string, mixed> */
    private function validatePayload(Request $request, bool $defaultVisible): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'title_id' => 'nullable|string|max:200',
            'issuer' => 'required|string|max:150',
            'issuer_id' => 'nullable|string|max:150',
            'category' => 'required|string|in:olympiad,internship,recommendation,certification,academic',
            'issued_date' => 'nullable|string|max:40',
            'description' => 'nullable|string|max:1000',
            'description_id' => 'nullable|string|max:1000',
            'credential_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg,webp|max:10240',
            'credential_url' => 'nullable|url|max:500',
            'order' => 'nullable|integer|min:0',
            'is_visible' => 'nullable|boolean',
        ]);

        $validated['order'] = (int) ($validated['order'] ?? 0);
        $validated['is_visible'] = $request->boolean('is_visible', $defaultVisible);

        return $validated;
    }
}
