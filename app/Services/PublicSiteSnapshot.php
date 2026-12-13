<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\CodingProject;
use App\Models\Education;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Support\Collection;

class PublicSiteSnapshot
{
    /**
     * Return only the records that are intended for an anonymous visitor.
     * Private submissions and all administrator-only fields stay out of this
     * payload because it is copied into a static deployment.
     *
     * @return array<string, mixed>
     */
    public function data(): array
    {
        $educations = Education::query()->orderBy('id')->get();
        $softSkills = Skill::query()->where('type', 'soft')->orderBy('id')->get();
        $hardSkills = Skill::query()->where('type', 'hard')->orderBy('id')->get();
        $projects = Project::query()->visible()->orderBy('order')->orderBy('id')->get();
        $codingProjects = CodingProject::query()->with('projectDetail')->orderBy('order')->orderByDesc('year')->get();
        $achievements = Achievement::query()->visible()->orderBy('order')->orderByDesc('id')->get();
        $testimonials = Testimonial::query()->whereRaw('is_approved IS TRUE')->latest()->take(6)->get();
        $posts = Post::query()->whereRaw('is_published IS TRUE')->latest()->get();

        return [
            'educations' => $educations->map(fn (Education $education) => [
                'institution' => $education->institution,
                'institution_id' => $education->institution_id,
                'degree' => $education->degree,
                'degree_id' => $education->degree_id,
                'field_of_study' => $education->field_of_study,
                'field_of_study_id' => $education->field_of_study_id,
                'start_year' => $education->start_year,
                'end_year' => $education->end_year,
                'description' => $education->description,
                'description_id' => $education->description_id,
            ])->values()->all(),
            'skills' => [
                'soft' => $this->skills($softSkills),
                'hard' => $this->skills($hardSkills),
            ],
            'projects' => $projects->map(fn (Project $project) => [
                'title' => $project->title,
                'title_id' => $project->title_id,
                'description' => $project->description,
                'description_id' => $project->description_id,
                'image_url' => $project->formatted_image_url,
                'project_url' => $project->project_url,
                'github_url' => $project->github_url,
                'technologies' => $project->getTechnologiesArray(),
                'order' => $project->order,
            ])->values()->all(),
            'coding_projects' => $codingProjects->map(fn (CodingProject $project) => [
                'title' => $project->title,
                'title_id' => $project->title_id,
                'description' => $project->description,
                'description_id' => $project->description_id,
                'image_url' => $project->formatted_image_url,
                'demo_url' => $project->demo_url,
                'github_url' => $project->github_url,
                'technologies' => $project->getTechnologiesArray(),
                'category' => $project->category,
                'category_id' => $project->category_id,
                'year' => $project->year,
                'order' => $project->order,
                'type' => $project->type,
                'architecture_diagram' => $project->architecture_diagram,
                'architecture_diagram_id' => $project->architecture_diagram_id,
                'database_schema' => $project->database_schema,
                'code_snippet' => $project->code_snippet,
                'project_detail' => $project->projectDetail ? [
                    'system_architecture' => $project->projectDetail->system_architecture,
                    'system_architecture_id' => $project->projectDetail->system_architecture_id,
                    'database_schema' => $project->projectDetail->database_schema,
                    'code_snippets' => $project->projectDetail->code_snippets,
                    'technical_specs' => $project->projectDetail->technical_specs,
                    'technical_specs_id' => $project->projectDetail->technical_specs_id,
                ] : null,
            ])->values()->all(),
            'achievements' => $achievements->map(fn (Achievement $achievement) => [
                'title' => $achievement->title,
                'title_id' => $achievement->title_id,
                'issuer' => $achievement->issuer,
                'issuer_id' => $achievement->issuer_id,
                'category' => $achievement->category,
                'issued_date' => $achievement->issued_date,
                'description' => $achievement->description,
                'description_id' => $achievement->description_id,
                'credential_url' => $achievement->credential_url,
                'order' => $achievement->order,
            ])->values()->all(),
            'testimonials' => $testimonials->map(fn (Testimonial $testimonial) => [
                'name' => $testimonial->name,
                'position' => $testimonial->position,
                'message' => $testimonial->message,
                'rating' => $testimonial->rating,
                'image_url' => $testimonial->image_url,
                'created_at' => optional($testimonial->created_at)->toIso8601String(),
            ])->values()->all(),
            'posts' => $posts->map(fn (Post $post) => [
                'title' => $post->title,
                'title_id' => $post->title_id,
                'slug' => $post->slug,
                'category' => $post->category,
                'category_id' => $post->category_id,
                'excerpt' => $post->excerpt,
                'excerpt_id' => $post->excerpt_id,
                'safe_content' => $post->safe_content,
                'safe_content_id' => $post->safe_content_id,
                'published_at' => optional($post->created_at)->toIso8601String(),
            ])->values()->all(),
        ];
    }

    /** @return array<int, array{name: mixed, name_id: mixed}> */
    private function skills(Collection $skills): array
    {
        return $skills->map(fn (Skill $skill) => [
            'name' => $skill->name,
            'name_id' => $skill->name_id ?: $skill->name,
        ])->values()->all();
    }

    /** @return array<string, string> */
    public function renderedPages(): array
    {
        $educations = Education::query()->orderBy('id')->get();
        $softSkills = Skill::query()->where('type', 'soft')->orderBy('id')->get();
        $hardSkills = Skill::query()->where('type', 'hard')->orderBy('id')->get();
        $projects = Project::query()->visible()->orderBy('order')->orderBy('id')->get();
        $codingProjects = CodingProject::query()->with('projectDetail')->orderBy('order')->orderByDesc('year')->get();
        $achievements = Achievement::query()->visible()->orderBy('order')->orderByDesc('id')->get();
        $testimonials = Testimonial::query()->whereRaw('is_approved IS TRUE')->latest()->take(6)->get();
        $posts = Post::query()->whereRaw('is_published IS TRUE')->latest()->get();

        return [
            '/' => view('portfolio.index', compact('educations', 'softSkills', 'hardSkills', 'projects', 'codingProjects', 'achievements'))->render(),
            '/portfolio' => view('portfolio.index', compact('educations', 'softSkills', 'hardSkills', 'projects', 'codingProjects', 'achievements'))->render(),
            '/guestbook' => view('portfolio.guestbook', compact('testimonials', 'posts'))->render(),
        ];
    }
}
