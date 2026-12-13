<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Services\PublicSitePublisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function __construct(private readonly PublicSitePublisher $publisher) {}

    public function index(): View
    {
        $educations = Education::orderBy('id')->get();

        return view('admin.educations', compact('educations'));
    }

    public function store(Request $request): RedirectResponse
    {
        Education::create($this->validated($request));

        return redirect()->route('admin.educations.index')->with('success', $this->publisher->markUnpublished());
    }

    public function update(Request $request, Education $education): RedirectResponse
    {
        $education->update($this->validated($request));

        return redirect()->route('admin.educations.index')->with('success', $this->publisher->markUnpublished());
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        return redirect()->route('admin.educations.index')->with('success', $this->publisher->markUnpublished());
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'institution' => ['required', 'string', 'max:150'],
            'institution_id' => ['nullable', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:150'],
            'degree_id' => ['nullable', 'string', 'max:150'],
            'field_of_study' => ['required', 'string', 'max:150'],
            'field_of_study_id' => ['nullable', 'string', 'max:150'],
            'start_year' => ['required', 'string', 'max:30'],
            'end_year' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1000'],
            'description_id' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
