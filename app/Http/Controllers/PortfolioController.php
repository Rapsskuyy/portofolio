<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\CodingProject;
use App\Models\Education;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectDetail;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(string $initialLang = 'en'): Response
    {
        $resolvedLang = in_array($initialLang, ['en', 'id'], true) ? $initialLang : 'en';

        $data = Cache::remember('portfolio.home.data', now()->addMinutes(5), function (): array {
            $codingProjects = $this->normalizeCodingProjects(
                CodingProject::with('projectDetail')->orderBy('order')->orderBy('year', 'desc')->get()
            );
            $achievements = $this->normalizeAchievements(
                Achievement::visible()->orderBy('order')->orderByDesc('id')->get()
            );

            return [
                'educations' => Education::orderBy('id')->get(),
                'softSkills' => Skill::where('type', 'soft')->get(),
                'hardSkills' => Skill::where('type', 'hard')->get(),
                'projects' => Project::whereRaw('is_visible IS TRUE')->orderBy('order')->orderBy('id', 'asc')->get(),
                'codingProjects' => $codingProjects,
                'achievements' => $achievements,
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

    /**
     * Keep public coding project data factually aligned with CV/PRD v2 even if
     * a live database row has legacy casing/stack values or has not been seeded yet.
     */
    private function normalizeCodingProjects(Collection $codingProjects): Collection
    {
        $hasEvote = false;
        $hasBkk = false;

        foreach ($codingProjects as $project) {
            $titleLower = strtolower(trim((string) $project->title));
            $project->description = str_replace('—', '-', (string) $project->description);
            if ($project->description_id !== null) {
                $project->description_id = str_replace('—', '-', (string) $project->description_id);
            }

            $techs = $project->getTechnologiesArray();
            if (is_array($techs) && count($techs) > 0) {
                $project->technologies = array_values(array_map(
                    static fn ($tech) => str_ireplace('typescript', 'JavaScript', trim((string) $tech)),
                    $techs
                ));
            }

            if ($titleLower === 'system e-vote' || $titleLower === 'system e-voting smkn 1 depok') {
                $hasEvote = true;
                if (empty($project->title_id)) {
                    $project->title_id = 'Sistem E-Voting SMKN 1 Depok';
                }
                $project->technologies = ['Laravel', 'Inertia.js', 'React', 'JavaScript', 'MySQL'];
                $project->year = 2026;
                $project->order = 0;
                $project->github_url = null;
                if (! $project->projectDetail) {
                    $detail = new ProjectDetail([
                        'system_architecture' => "1. Voter enters anonymous booth session with verified single-use token.\n2. React + Inertia.js renders ballots for 2 MPK pairs and 3 OSIS candidates.\n3. Laravel validates token state and persists ballot atomically inside MySQL.\n4. Admin dashboard aggregates live counts and exports official Excel reports.",
                        'system_architecture_id' => "1. Pemilih masuk sesi bilik anonim dengan token sekali pakai terverifikasi.\n2. React + Inertia.js menampilkan surat suara untuk 2 pasangan MPK dan 3 kandidat OSIS.\n3. Laravel memvalidasi status token dan menyimpan suara secara atomik di MySQL.\n4. Dashboard admin menampilkan rekap langsung dan mengekspor laporan Excel resmi.",
                        'technical_specs' => "Scale: 1,000-1,500 voters (grades 10-12, teachers, staff)\nBallot Scope: 2 MPK pairs & 3 OSIS candidates\nImpact: 2-3 hours manual counting reduced to real-time tallying with zero invalid ballots among submitted votes and Excel report export\nChallenge: Day before election day, older Android/Chrome school tablets displayed a blank white screen.\nResolution: Removed a crashing plugin, lowered JS/CSS build targets, added compatibility polyfills, and adjusted server connection settings for stable school Wi-Fi.",
                        'technical_specs_id' => "Skala: 1.000-1.500 pemilih (kelas 10-12, guru, dan staf)\nCakupan Surat Suara: 2 pasangan MPK & 3 kandidat OSIS\nDampak: Penghitungan manual 2-3 jam menjadi rekap real-time tanpa suara tidak sah dari suara masuk serta ekspor laporan Excel\nTantangan: Sehari sebelum pemilihan, tablet sekolah Android/Chrome lama menampilkan layar putih kosong.\nSolusi: Menghapus plugin penyebab crash, menurunkan target build JS/CSS, menambahkan polyfill kompatibilitas, dan menyesuaikan koneksi server agar stabil di Wi-Fi sekolah.",
                    ]);
                    $project->setRelation('projectDetail', $detail);
                }
            } elseif (str_contains($titleLower, 'e-vot') || str_contains($titleLower, 'evote')) {
                $hasEvote = true;
            }

            if (str_contains($titleLower, 'bkk')) {
                $hasBkk = true;
                $project->order = 1;
            }
        }

        if (! $hasBkk) {
            $bkk = new CodingProject([
                'title' => 'Website BKK SMKN 1 Depok',
                'title_id' => 'Website BKK SMKN 1 Depok',
                'description' => 'Designing the codebase architecture, backend logic, and MySQL schema for the SMKN 1 Depok Career Center (BKK) job portal ahead of its planned 2027 launch for alumni and fresh graduates.',
                'description_id' => 'Merancang arsitektur kode, logika backend, dan skema MySQL untuk portal karier Bursa Kerja Khusus (BKK) SMKN 1 Depok menjelang peluncuran yang direncanakan pada 2027 bagi alumni dan fresh graduate.',
                'image_url' => null,
                'demo_url' => null,
                'github_url' => null,
                'technologies' => ['Laravel', 'MySQL'],
                'category' => 'web',
                'category_id' => 'Web',
                'type' => 'school',
                'year' => 2026,
                'order' => 1,
            ]);
            $bkk->id = 'bkk-preview';
            $bkkDetail = new ProjectDetail([
                'system_architecture' => "Status: In Development (Target: 2027)\nRole: Team Project (Code Architect & Backend Developer)\nPlanned modules: job vacancy listings, partner company directory, alumni registration, and application tracking backed by Laravel and MySQL.",
                'system_architecture_id' => "Status: Dalam Pengembangan (Target: 2027)\nPeran: Proyek Tim (Code Architect & Backend Developer)\nModul terencana: daftar lowongan kerja, direktori perusahaan mitra, registrasi alumni, dan pelacakan lamaran berbasis Laravel dan MySQL.",
                'technical_specs' => "Status: In Development (Target: 2027)\nScope: Team Project\nRole: Code Architect & Backend Developer\nRepository: Private Team Repository",
                'technical_specs_id' => "Status: Dalam Pengembangan (Target: 2027)\nCakupan: Proyek Tim\nPeran: Code Architect & Backend Developer\nRepositori: Repositori Tim Privat",
                'database_schema' => [
                    ['table' => 'companies', 'columns' => 'id, name, sector, verification_status, created_at'],
                    ['table' => 'job_vacancies', 'columns' => 'id, company_id, title, deadline_at, status'],
                    ['table' => 'applications', 'columns' => 'id, job_vacancy_id, alumni_user_id, stage, submitted_at'],
                ],
            ]);
            $bkk->setRelation('projectDetail', $bkkDetail);
            $codingProjects->push($bkk);
        }

        return $codingProjects->sortBy([
            ['order', 'asc'],
            ['year', 'desc'],
        ])->values();
    }

    /**
     * Normalize em dashes and ensure the redacted OPSM 2026 Absolute Winner &
     * TOEIC certificate cards are visible even before the production DB seeder runs.
     */
    private function normalizeAchievements(Collection $achievements): Collection
    {
        $hasOpsmInformatics = false;
        $hasOpsmMath = false;
        $hasToeic = false;

        foreach ($achievements as $achievement) {
            $achievement->title = str_replace('—', '-', (string) $achievement->title);
            if ($achievement->title_id !== null) {
                $achievement->title_id = str_replace('—', '-', (string) $achievement->title_id);
            }
            if ($achievement->description !== null) {
                $achievement->description = str_replace(['—', '88-91/100'], ['-', '88.10/100'], (string) $achievement->description);
            }
            if ($achievement->description_id !== null) {
                $achievement->description_id = str_replace(['—', '88-91/100', '88.10/100'], ['-', '88,10/100', '88,10/100'], (string) $achievement->description_id);
            }
            $titleLower = strtolower($achievement->title);
            if (str_contains($titleLower, 'opsm') && str_contains($titleLower, 'informatic')) {
                $hasOpsmInformatics = true;
            }
            if (str_contains($titleLower, 'opsm') && (str_contains($titleLower, 'math') || str_contains($titleLower, 'matematik'))) {
                $hasOpsmMath = true;
            }
            if (str_contains($titleLower, 'toeic')) {
                $hasToeic = true;
            }
        }

        // Shift existing records down slightly only when injecting OPSM cards at the front.
        if (! $hasOpsmInformatics || ! $hasOpsmMath) {
            foreach ($achievements as $achievement) {
                $achievement->order = max(2, (int) $achievement->order + 2);
            }
        }

        if (! $hasOpsmInformatics) {
            $achievements->push(new Achievement([
                'title' => 'Absolute Winner & Gold Medalist - Informatics (OPSM 2026)',
                'title_id' => 'Absolute Winner & Peraih Medali Emas - Informatika (OPSM 2026)',
                'issuer' => 'Olimpiade Pelajar Sains Muda (OPSM) - Garuda Sains Muda',
                'issuer_id' => 'Olimpiade Pelajar Sains Muda (OPSM) - Garuda Sains Muda',
                'category' => 'olympiad',
                'issued_date' => 'Dec 2026',
                'description' => 'Absolute Winner (First Place, West Java Province) and Gold Medalist in Informatics (SMA/MA/SMK) at Olimpiade Pelajar Sains Muda (OPSM), National Competition - Provincial Division, 27 December 2026. Certificate number and verification QR code are redacted for privacy.',
                'description_id' => 'Absolute Winner (Juara 1 Provinsi Jawa Barat) dan Peraih Medali Emas bidang Informatika (SMA/MA/SMK) pada Olimpiade Pelajar Sains Muda (OPSM), Kompetisi Nasional Divisi Provinsi, 27 Desember 2026. Nomor sertifikat dan kode QR verifikasi ditutup demi privasi.',
                'credential_url' => '/images/achievements/opsm-2026-informatics-redacted.webp',
                'order' => 0,
                'is_visible' => true,
            ]));
        }

        if (! $hasOpsmMath) {
            $achievements->push(new Achievement([
                'title' => 'Absolute Winner & Gold Medalist - Mathematics (OPSM 2026)',
                'title_id' => 'Absolute Winner & Peraih Medali Emas - Matematika (OPSM 2026)',
                'issuer' => 'Olimpiade Pelajar Sains Muda (OPSM) - Garuda Sains Muda',
                'issuer_id' => 'Olimpiade Pelajar Sains Muda (OPSM) - Garuda Sains Muda',
                'category' => 'olympiad',
                'issued_date' => 'Dec 2026',
                'description' => 'Absolute Winner (First Place, West Java Province) and Gold Medalist in Mathematics (SMA/MA/SMK) at Olimpiade Pelajar Sains Muda (OPSM), National Competition - Provincial Division, 27 December 2026. Certificate number and verification QR code are redacted for privacy.',
                'description_id' => 'Absolute Winner (Juara 1 Provinsi Jawa Barat) dan Peraih Medali Emas bidang Matematika (SMA/MA/SMK) pada Olimpiade Pelajar Sains Muda (OPSM), Kompetisi Nasional Divisi Provinsi, 27 Desember 2026. Nomor sertifikat dan kode QR verifikasi ditutup demi privasi.',
                'credential_url' => '/images/achievements/opsm-2026-mathematics-redacted.webp',
                'order' => 1,
                'is_visible' => true,
            ]));
        }

        if (! $hasToeic) {
            $achievements->push(new Achievement([
                'title' => 'TOEIC Certificate (Score: 485, Jul 2026)',
                'title_id' => 'Sertifikat TOEIC (Skor: 485, Jul 2026)',
                'issuer' => 'ETS / PT International Test Center (Direktorat SMK)',
                'issuer_id' => 'ETS / PT International Test Center (Direktorat SMK)',
                'category' => 'certification',
                'issued_date' => 'Jul 2026',
                'description' => 'Official score: 485/990 (Basic / A2 · Listening: 335, Reading: 150). Test date 29 July 2026, valid until 29 July 2028. Preparing for IELTS/TOEFL ahead of 2027 intake.',
                'description_id' => 'Skor resmi: 485/990 (Basic / A2 · Listening: 335, Reading: 150). Tanggal tes 29 Juli 2026, berlaku hingga 29 Juli 2028. Sedang mempersiapkan IELTS/TOEFL untuk intake 2027.',
                'credential_url' => '/images/achievements/toeic-2026-redacted.webp',
                'order' => 3,
                'is_visible' => true,
            ]));
        }

        return $achievements->sortBy('order')->values();
    }
}
