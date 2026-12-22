<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\CodingProject;
use App\Models\Education;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(string $initialLang = 'en'): Response
    {
        $resolvedLang = in_array($initialLang, ['en', 'id'], true) ? $initialLang : 'en';

        $data = Cache::remember('portfolio.home.data', now()->addMinutes(5), static function (): array {
            return [
                'educations' => Education::orderBy('id')->get(),
                'softSkills' => Skill::where('type', 'soft')->get(),
                'hardSkills' => Skill::where('type', 'hard')->get(),
                'projects' => Project::whereRaw('is_visible IS TRUE')->orderBy('order')->orderBy('id', 'asc')->get(),
                'codingProjects' => CodingProject::with('projectDetail')->orderBy('order')->orderBy('year', 'desc')->get(),
                'achievements' => Achievement::visible()->orderBy('order')->orderByDesc('id')->get(),
            ];
        });

        $data['initialLang'] = $resolvedLang;

        return response()->view('portfolio.index', $data)
            ->header('Cache-Control', 'public, max-age=0, s-maxage=60, stale-while-revalidate=300');
    }

    public function indexEn(): Response
    {
        return $this->index('en');
    }

    public function indexId(): Response
    {
        return $this->index('id');
    }

    public function guestbook(): View
    {
        $testimonials = Testimonial::whereRaw('is_approved IS TRUE')->latest()->take(6)->get();
        $posts = Post::whereRaw('is_published IS TRUE')->latest()->get();

        return view('portfolio.guestbook', compact('testimonials', 'posts'));
    }

    public function sitemap(): Response
    {
        $baseUrl = rtrim((string) config('public-site.public_url', url('/')), '/');
        $lastMod = now()->toAtomString();

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{$baseUrl}/</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{$baseUrl}/en</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{$baseUrl}/id</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{$baseUrl}/guestbook</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
</urlset>
XML;

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
