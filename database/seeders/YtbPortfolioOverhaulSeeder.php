<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\CodingProject;
use App\Models\Education;
use App\Models\Project;
use App\Models\ProjectDetail;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class YtbPortfolioOverhaulSeeder extends Seeder
{
    public function run(): void
    {
        $this->syncEducation();
        $this->syncSkills();
        $this->syncCodingProjects();
        $this->syncAchievements();
        $this->cleanEmDashes();

        Cache::forget('portfolio.home.data');
    }

    private function syncEducation(): void
    {
        Education::updateOrCreate(
            ['institution' => 'SDN Cibubur 10'],
            [
                'institution_id' => 'SDN Cibubur 10',
                'degree' => 'Elementary School',
                'degree_id' => 'Sekolah Dasar',
                'field_of_study' => 'Primary Education',
                'field_of_study_id' => 'Pendidikan Dasar',
                'start_year' => '2015',
                'end_year' => '2021',
                'description' => 'Fundamental elementary education and core academic character building.',
                'description_id' => 'Pendidikan dasar dan pembentukan karakter akademik yang fundamental.',
            ]
        );

        Education::updateOrCreate(
            ['institution' => 'SMPN 15 Depok'],
            [
                'institution_id' => 'SMPN 15 Depok',
                'degree' => 'Junior High School',
                'degree_id' => 'Sekolah Menengah Pertama',
                'field_of_study' => 'General Academic Curriculum',
                'field_of_study_id' => 'Kurikulum Akademik Umum',
                'start_year' => '2021',
                'end_year' => '2024',
                'description' => 'Secondary education with strong academic standing and two terms of OSIS leadership (Vice President 2022-2023, Head of Political Affairs 2023-2024).',
                'description_id' => 'Pendidikan menengah dengan capaian akademik baik dan dua periode kepemimpinan OSIS (Wakil Ketua 2022-2023, Kepala Bidang Politik 2023-2024).',
            ]
        );

        Education::updateOrCreate(
            ['institution' => 'SMKN 1 Depok'],
            [
                'institution_id' => 'SMKN 1 Depok',
                'degree' => 'Vocational High School (Grade 12)',
                'degree_id' => 'SMK (Kelas 12)',
                'field_of_study' => 'Software Engineering & Game Development (PPLG)',
                'field_of_study_id' => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                'start_year' => '2024',
                'end_year' => '2027 (Expected)',
                'description' => 'Report card average 88.10/100, Rank #1 in class (Grade 11), consistently Top 10. Focus areas: Fullstack Web Development, Relational Database Design (MySQL), Backend Code Architecture, Laravel.',
                'description_id' => 'Rata-rata rapor 88,10/100, Peringkat #1 di kelas (Kelas 11), konsisten Top 10. Fokus: Fullstack Web Development, Desain Basis Data Relasional (MySQL), Arsitektur Kode Backend, Laravel.',
            ]
        );
    }

    private function syncSkills(): void
    {
        $hardSkills = [
            ['name' => 'HTML', 'proficiency' => 95],
            ['name' => 'CSS', 'proficiency' => 92],
            ['name' => 'JavaScript', 'proficiency' => 82],
            ['name' => 'PHP', 'proficiency' => 89],
            ['name' => 'Java', 'proficiency' => 72],
            ['name' => 'Kotlin', 'proficiency' => 72],
            ['name' => 'Laravel', 'proficiency' => 88],
            ['name' => 'Inertia.js', 'proficiency' => 78],
            ['name' => 'React', 'proficiency' => 76],
            ['name' => 'Bootstrap', 'proficiency' => 85],
            ['name' => 'Tailwind CSS', 'proficiency' => 80],
            ['name' => 'MySQL', 'proficiency' => 90],
            ['name' => 'Supabase', 'proficiency' => 74],
            ['name' => 'Vercel', 'proficiency' => 76],
            ['name' => 'Git', 'proficiency' => 80],
            ['name' => 'GitHub', 'proficiency' => 82],
            ['name' => 'Laragon', 'proficiency' => 85],
            ['name' => 'VS Code', 'proficiency' => 90],
            ['name' => 'Figma', 'proficiency' => 78],
            ['name' => 'Android Studio', 'proficiency' => 72],
            ['name' => 'Vite', 'proficiency' => 75],
            ['name' => 'Blender', 'proficiency' => 70],
            ['name' => 'Unity', 'proficiency' => 65],
            ['name' => 'Roblox', 'proficiency' => 65],
            ['name' => 'Canva', 'proficiency' => 75],
        ];

        // Remove combined legacy entry if individual HTML & CSS entries exist.
        Skill::where('type', 'hard')->where('name', 'HTML/CSS')->delete();

        foreach ($hardSkills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name'], 'type' => 'hard'],
                ['name_id' => $skill['name'], 'proficiency' => $skill['proficiency']]
            );
        }
    }

    private function syncCodingProjects(): void
    {
        // Update existing E-Vote record without creating a duplicate row.
        $evote = CodingProject::whereIn('title', ['System E-vote', 'SMKN 1 Depok E-Voting System'])->first();

        $evoteAttributes = [
            'title' => 'SMKN 1 Depok E-Voting System',
            'title_id' => 'Sistem E-Voting SMKN 1 Depok',
            'description' => 'Web-based electronic voting platform for OSIS and MPK elections serving 1,000-1,500 voters (grades 10-12, teachers, and staff) with real-time tallying, zero invalid ballots among submitted votes, and Excel export.',
            'description_id' => 'Platform pemungutan suara elektronik berbasis web untuk pemilihan OSIS dan MPK bagi 1.000-1.500 pemilih (kelas 10-12, guru, dan staf) dengan rekap real-time, nol suara tidak sah dari suara yang masuk, dan ekspor Excel.',
            'image_url' => $evote?->image_url ?: 'images/coding-projects/project_1791536588_6ac8adcc175fa.webp',
            'demo_url' => null,
            'github_url' => null,
            'technologies' => ['Laravel', 'Inertia.js', 'React', 'JavaScript', 'MySQL'],
            'category' => 'web',
            'category_id' => 'Web',
            'type' => 'school',
            'year' => 2026,
            'order' => 0,
            'architecture_diagram' => 'Student/Staff Tablet -> Laravel + Inertia.js (React/JS) -> Atomic Vote Controller -> MySQL -> Real-Time Tally & Excel Export',
            'architecture_diagram_id' => 'Tablet Siswa/Guru -> Laravel + Inertia.js (React/JS) -> Controller Voting Atomik -> MySQL -> Rekap Real-Time & Ekspor Excel',
        ];

        if ($evote) {
            $evote->update($evoteAttributes);
        } else {
            $evote = CodingProject::create($evoteAttributes);
        }

        ProjectDetail::updateOrCreate(
            ['coding_project_id' => $evote->id],
            [
                'system_architecture' => "1. Voter enters anonymous booth session with verified single-use token.\n2. React + Inertia.js renders ballots for 2 MPK pairs and 3 OSIS candidates.\n3. Laravel validates token state and persists ballot atomically inside MySQL.\n4. Admin dashboard aggregates live counts and exports official Excel reports.",
                'system_architecture_id' => "1. Pemilih masuk sesi bilik anonim dengan token sekali pakai terverifikasi.\n2. React + Inertia.js menampilkan surat suara untuk 2 pasangan MPK dan 3 kandidat OSIS.\n3. Laravel memvalidasi status token dan menyimpan suara secara atomik di MySQL.\n4. Dashboard admin menampilkan rekap langsung dan mengekspor laporan Excel resmi.",
                'technical_specs' => "Scale: 1,000-1,500 voters (grades 10-12, teachers, staff)\nBallot Scope: 2 MPK pairs & 3 OSIS candidates\nImpact: 2-3 hours manual counting reduced to real-time tallying with zero invalid ballots among submitted votes\nChallenge: Day before election day, older Android/Chrome school tablets displayed a blank white screen.\nResolution: Removed an incompatible plugin, lowered JS/CSS build targets, added compatibility polyfills, and tuned server connection settings for stable school Wi-Fi.\nLesson: Think about real users' devices from the start, not only after the app is finished.",
                'technical_specs_id' => "Skala: 1.000-1.500 pemilih (kelas 10-12, guru, dan staf)\nCakupan Surat Suara: 2 pasangan MPK & 3 kandidat OSIS\nDampak: Penghitungan manual 2-3 jam menjadi rekap real-time dengan nol suara tidak sah dari suara masuk\nTantangan: Sehari sebelum pemilihan, tablet sekolah Android/Chrome lama menampilkan layar putih kosong.\nSolusi: Menghapus plugin yang tidak kompatibel, menurunkan target build JS/CSS, menambahkan polyfill kompatibilitas, dan menyesuaikan koneksi server agar stabil di Wi-Fi sekolah.\nPelajaran: Pikirkan perangkat nyata pengguna sejak awal, bukan hanya setelah aplikasi selesai.",
                'database_schema' => [
                    ['table' => 'voters', 'columns' => 'id, voter_token_hash, voter_group, has_voted_osis, has_voted_mpk, voted_at'],
                    ['table' => 'candidates', 'columns' => 'id, election_type, ballot_number, name, photo_path'],
                    ['table' => 'votes', 'columns' => 'id, election_type, candidate_id, created_at'],
                ],
                'code_snippets' => null,
            ]
        );

        // Add or update Website BKK SMKN 1 Depok beside E-Voting.
        $bkk = CodingProject::updateOrCreate(
            ['title' => 'Website BKK SMKN 1 Depok'],
            [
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
                'architecture_diagram' => 'Alumni & Partner Companies -> Laravel Backend (In Development) -> Normalized MySQL Schema (Vacancies, Applications, Tracer Study)',
                'architecture_diagram_id' => 'Alumni & Perusahaan Mitra -> Backend Laravel (Dalam Pengembangan) -> Skema MySQL Ternormalisasi (Lowongan, Lamaran, Tracer Study)',
            ]
        );

        ProjectDetail::updateOrCreate(
            ['coding_project_id' => $bkk->id],
            [
                'system_architecture' => "Status: In Development (Target Launch: 2027)\nRole: Team Project (Code Architect & Backend Developer)\nPlanned modules: job vacancy listings, partner company directory, alumni registration, and application tracking backed by Laravel and MySQL.",
                'system_architecture_id' => "Status: Dalam Pengembangan (Target Rilis: 2027)\nPeran: Proyek Tim (Code Architect & Backend Developer)\nModul terencana: daftar lowongan kerja, direktori perusahaan mitra, registrasi alumni, dan pelacakan lamaran berbasis Laravel dan MySQL.",
                'technical_specs' => "Status: In Development (Target: 2027)\nScope: Team Project\nRole: Code Architect & Backend Developer\nRepository: Private Team Repository",
                'technical_specs_id' => "Status: Dalam Pengembangan (Target: 2027)\nCakupan: Proyek Tim\nPeran: Code Architect & Backend Developer\nRepositori: Repositori Tim Privat",
                'database_schema' => [
                    ['table' => 'companies', 'columns' => 'id, name, sector, verification_status, created_at'],
                    ['table' => 'job_vacancies', 'columns' => 'id, company_id, title, deadline_at, status'],
                    ['table' => 'applications', 'columns' => 'id, job_vacancy_id, alumni_user_id, stage, submitted_at'],
                ],
                'code_snippets' => null,
            ]
        );

        // Keep Sarpras prominent in the third desktop slot and shift older items cleanly.
        $orderMap = [
            'Sarpras School Asset Borrowing System' => 2,
            'SMKN 1 Depok School Canteen App' => 3,
            'Portfolio UI/UX Concept' => 4,
            'Course Platform UI/UX - PT Komari' => 5,
            "McDonald's Landing Page Clone" => 6,
            '3D Classroom Environment' => 7,
            '3D Fantasy Sword Asset' => 8,
        ];

        foreach ($orderMap as $title => $order) {
            CodingProject::where('title', $title)
                ->orWhere('title', str_replace(' - ', ' — ', $title))
                ->update(['order' => $order]);
        }
    }

    private function syncAchievements(): void
    {
        // Replace legacy unscored TOEIC row so no duplicate appears.
        Achievement::where('title', 'TOEIC Certificate')->delete();

        $items = [
            [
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
            ],
            [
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
            ],
            [
                'title' => 'Gold Medalist - Informatics Olympiad',
                'title_id' => 'Peraih Medali Emas - Olimpiade Informatika',
                'issuer' => 'Olimpiade Siswa Berprestasi Nasional (OSBN)',
                'issuer_id' => 'Olimpiade Siswa Berprestasi Nasional (OSBN)',
                'category' => 'olympiad',
                'issued_date' => 'Sep 2026',
                'description' => 'National-level Gold Medal in the Informatics Olympiad (OSBN 2026).',
                'description_id' => 'Medali Emas tingkat nasional pada Olimpiade Informatika (OSBN 2026).',
                'credential_url' => null,
                'order' => 2,
                'is_visible' => true,
            ],
            [
                'title' => 'TOEIC Listening & Reading Certificate (485/990)',
                'title_id' => 'Sertifikat TOEIC Listening & Reading (485/990)',
                'issuer' => 'ETS / PT International Test Center (Direktorat SMK)',
                'issuer_id' => 'ETS / PT International Test Center (Direktorat SMK)',
                'category' => 'certification',
                'issued_date' => 'Jul 2026',
                'description' => 'Official score: 485/990 (Listening: 335, Reading: 150). Test date 29 July 2026, valid until 29 July 2028. Preparing for IELTS/TOEFL ahead of 2027 intake. Personal ID, date of birth, serial number, and QR code are redacted.',
                'description_id' => 'Skor resmi: 485/990 (Listening: 335, Reading: 150). Tanggal tes 29 Juli 2026, berlaku hingga 29 Juli 2028. Sedang mempersiapkan IELTS/TOEFL untuk intake 2027. Nomor identitas, tanggal lahir, nomor seri, dan kode QR ditutup demi privasi.',
                'credential_url' => '/images/achievements/toeic-2026-redacted.webp',
                'order' => 3,
                'is_visible' => true,
            ],
            [
                'title' => 'Academic Ranking - SMKN 1 Depok (PPLG)',
                'title_id' => 'Peringkat Akademik - SMKN 1 Depok (PPLG)',
                'issuer' => 'SMKN 1 Depok',
                'issuer_id' => 'SMKN 1 Depok',
                'category' => 'academic',
                'issued_date' => '2024-2026',
                'description' => 'Report card average 88.10/100, Rank #1 in class (Grade 11), consistently Top 10.',
                'description_id' => 'Rata-rata rapor 88,10/100, Peringkat #1 di kelas (Kelas 11), konsisten Top 10.',
                'credential_url' => null,
                'order' => 4,
                'is_visible' => true,
            ],
        ];

        foreach ($items as $item) {
            Achievement::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }

    private function cleanEmDashes(): void
    {
        foreach (CodingProject::all() as $project) {
            $dirty = false;
            foreach (['title', 'title_id', 'description', 'description_id', 'category', 'category_id'] as $field) {
                $raw = $project->getRawOriginal($field);
                if (! is_string($raw)) {
                    continue;
                }
                $cleaned = str_replace(['—', '3d Model', '3d model', 'Typescript'], ['-', '3D Model', '3D Model', 'JavaScript'], $raw);
                if ($cleaned !== $raw) {
                    $project->{$field} = $cleaned;
                    $dirty = true;
                }
            }
            if ($dirty) {
                $project->save();
            }
        }

        foreach (Project::all() as $project) {
            $dirty = false;
            foreach (['title', 'title_id', 'description', 'description_id'] as $field) {
                $raw = $project->getRawOriginal($field);
                if (is_string($raw) && str_contains($raw, '—')) {
                    $project->{$field} = str_replace('—', '-', $raw);
                    $dirty = true;
                }
            }
            if ($dirty) {
                $project->save();
            }
        }
    }
}
