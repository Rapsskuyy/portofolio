<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Educations (idempotent)
        Education::updateOrCreate(
            ['institution' => 'SDN Cibubur 10'],
            [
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
                'degree' => 'Vocational High School (Grade 12)',
                'degree_id' => 'SMK (Kelas 12)',
                'field_of_study' => 'Software Engineering & Game Development (PPLG)',
                'field_of_study_id' => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                'start_year' => '2024',
                'end_year' => '2027 (Expected)',
                'description' => 'Report card average 88-91/100, Rank #1 in class (Grade 11), consistently Top 10. Focus areas: Fullstack Web Development, Relational Database Design (MySQL), Backend Code Architecture, Laravel.',
                'description_id' => 'Rata-rata rapor 88-91/100, Peringkat #1 di kelas (Kelas 11), konsisten Top 10. Fokus: Fullstack Web Development, Desain Basis Data Relasional (MySQL), Arsitektur Kode Backend, Laravel.',
            ]
        );

        // Seed Soft Skills
        $softSkills = [
            ['name' => 'Komunikasi', 'proficiency' => 87],
            ['name' => 'Problem Solving', 'proficiency' => 93],
            ['name' => 'Creative Thinking', 'proficiency' => 87],
            ['name' => 'Leadership', 'proficiency' => 81],
            ['name' => 'Teamwork', 'proficiency' => 97],
        ];
        foreach ($softSkills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name'], 'type' => 'soft'],
                ['proficiency' => $skill['proficiency']]
            );
        }

        // Seed Hard Skills
        $hardSkills = [
            ['name' => 'PHP', 'proficiency' => 89],
            ['name' => 'Laravel', 'proficiency' => 65],
            ['name' => 'JavaScript', 'proficiency' => 74],
            ['name' => 'MySQL', 'proficiency' => 94],
            ['name' => 'HTML/CSS', 'proficiency' => 96],
            ['name' => 'Git', 'proficiency' => 74],
        ];

        foreach ($hardSkills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name'], 'type' => 'hard'],
                ['proficiency' => $skill['proficiency']]
            );
        }

        // Seed Projects - Gallery dari pengalaman organisasi
        Project::updateOrCreate(
            ['title' => 'Panitia Event Bulan Bahasa 2025'],
            [
                'description' => 'Berperan sebagai Sie Acara dalam menyelenggarakan acara Bulan Bahasa 2025. Bertanggung jawab mengatur rundown acara, koordinasi timeline, dan memastikan setiap segment berjalan sesuai rencana dengan sempurna.',
                'image_url' => 'projects/bulan_bahasa.webp',
                'project_url' => '#',
                'github_url' => '#',
                'technologies' => json_encode(['Event Planning', 'Rundown Management', 'Koordinasi']),
            ]
        );

        Project::updateOrCreate(
            ['title' => "Panitia Event One's Harmony 2025"],
            [
                'description' => 'Sebagai Sie Perlengkapan dalam event One\'s Harmony 2025. Mengelola semua aspek perlengkapan acara mulai dari persiapan, pengadaan, penempatan hingga pemeliharaan semua peralatan untuk kelancaran event.',
                'image_url' => 'projects/ones_harmony.webp',
                'project_url' => '#',
                'github_url' => '#',
                'technologies' => json_encode(['Manajemen Perlengkapan', 'Logistik', 'Koordinasi Tim']),
            ]
        );

        Project::updateOrCreate(
            ['title' => 'Juara Olimpiade Sains Nasional'],
            [
                'description' => 'Meraih juara 1 dalam Olimpiade Sains Nasional. Pencapaian ini merupakan hasil dari dedikasi, pembelajaran berkelanjutan, dan kerja keras dalam mempersiapkan diri menghadapi kompetisi tingkat nasional.',
                'image_url' => 'projects/olimpiade_sains.webp',
                'project_url' => '#',
                'github_url' => '#',
                'technologies' => json_encode(['Sains', 'Problem Solving', 'Kompetisi Nasional']),
            ]
        );

        Project::updateOrCreate(
            ['title' => 'MC: Project Kolaborasi Nusantara'],
            [
                'description' => 'Menjadi MC pada acara Project Kolaborasi Nusantara: memandu acara, menjaga alur, serta berkoordinasi dengan tim produksi dan peserta agar acara berjalan lancar.',
                'image_url' => 'projects/mc_kolaborasi_nusantara.webp',
                'project_url' => '#',
                'github_url' => '#',
                'technologies' => json_encode(['Public Speaking', 'MC', 'Koordinasi Tim']),
            ]
        );

        Project::updateOrCreate(
            ['title' => 'Panitia MPLS SMKN 1 Depok'],
            [
                'description' => 'Panitia MPLS di SMKN 1 Depok: bertugas dalam perencanaan orientasi, registrasi peserta, dan koordinasi kegiatan untuk menyambut siswa baru.',
                'image_url' => 'projects/panitia_mpls_smkn1_depok.webp',
                'project_url' => '#',
                'github_url' => '#',
                'technologies' => json_encode(['Organisasi', 'Registrasi', 'Koordinasi Kegiatan']),
            ]
        );

        Project::updateOrCreate(
            ['title' => "Master of Ceremony One's Harmony 2.0"],
            [
                'description' => "Menjadi Master of Ceremony pada event One's Harmony 2.0. Memandu jalannya seluruh rangkaian acara dari pembukaan hingga penutupan dengan energik dan profesional.",
                'image_url' => 'projects/mcOH2.0.webp',
                'project_url' => '#',
                'github_url' => '#',
                'technologies' => json_encode(['Public Speaking', 'MC', 'Event Host', 'Communication']),
            ]
        );

        Project::updateOrCreate(
            ['title' => 'Ketua Pelaksana Sidang Triwulan OSIS 2025'],
            [
                'description' => 'Memimpin sidang triwulan OSIS 2025 sebagai Ketua Pelaksana. Sidang ini membahas evaluasi program kerja OSIS dan memberikan saran serta masukan agar program kerja dapat berjalan dengan baik dan lancar. Bertanggung jawab dalam koordinasi agenda, moderasi diskusi, dan penyusunan hasil sidang.',
                'image_url' => 'projects/triwulan.webp',
                'project_url' => '#',
                'github_url' => '#',
                'technologies' => json_encode(['Leadership', 'Public Speaking', 'Event Management', 'Organizational Skills']),
            ]
        );

        // Testimonials table siap, menunggu pengunjung untuk mengisi
    }
}
