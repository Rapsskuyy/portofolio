<?php

namespace App\Console\Commands;

use App\Models\CodingProject;
use App\Models\Education;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class BackfillBilingualContent extends Command
{
    protected $signature = 'portfolio:backfill-bilingual';

    protected $description = 'Backfill Indonesian (*_id) columns for existing Education, Skill, CodingProject, and Gallery Project rows without overwriting admin edits';

    public function handle(): int
    {
        $idTranslations = require resource_path('lang/id/portfolio.php');

        $eduMap = [
            'SDN Cibubur 10' => 'sd',
            'SMPN 15 Depok' => 'smp',
            'SMKN 1 Depok' => 'smk',
        ];
        $eduUpdated = 0;
        foreach (Education::all() as $education) {
            $key = $eduMap[$education->institution] ?? null;
            if (! $key || ! isset($idTranslations['education'][$key])) {
                continue;
            }
            $tr = $idTranslations['education'][$key];
            $dirty = false;
            if (empty($education->degree_id) && ! empty($tr['degree'])) {
                $education->degree_id = $tr['degree'];
                $dirty = true;
            }
            if (empty($education->field_of_study_id) && ! empty($tr['field'])) {
                $education->field_of_study_id = $tr['field'];
                $dirty = true;
            }
            if (empty($education->description_id) && ! empty($tr['desc'])) {
                $education->description_id = $tr['desc'];
                $dirty = true;
            }
            if ($dirty) {
                $education->save();
                $eduUpdated++;
            }
        }

        $skillMap = [
            'communication' => 'Komunikasi',
            'problem solving' => 'Pemecahan Masalah',
            'creative thinking' => 'Berpikir Kreatif',
            'leadership' => 'Kepemimpinan',
            'teamwork' => 'Kerja Sama Tim',
            'time management' => 'Manajemen Waktu',
            'adaptability' => 'Kemampuan Adaptasi',
            'public speaking' => 'Berbicara di Depan Umum',
            'critical thinking' => 'Berpikir Kritis',
            'git hub' => 'GitHub',
        ];
        $skillsUpdated = 0;
        foreach (Skill::all() as $skill) {
            $norm = mb_strtolower(trim((string) $skill->name));
            $dirty = false;
            if ($norm === 'git hub') {
                $skill->name = 'GitHub';
                $dirty = true;
            }
            if (empty($skill->name_id) && isset($skillMap[$norm])) {
                $skill->name_id = $skillMap[$norm];
                $dirty = true;
            }
            if ($dirty) {
                $skill->save();
                $skillsUpdated++;
            }
        }

        $cpMap = [
            'System E-vote' => 'evote',
            '3D Classroom Environment' => 'classroom3d',
            '3D Fantasy Sword Asset' => 'sword3d',
            'Portfolio UI/UX Concept' => 'portoUi',
            'Course Platform UI/UX - PT Komari' => 'komariUi',
            "McDonald's Landing Page Clone" => 'mcdClone',
            'SMKN 1 Depok School Canteen App' => 'canteenApp',
            'Wandek Airlines Ticketing System' => 'wandekAirlines',
            'PT Komari Online Learning Portal' => 'komariPortal',
            'Sarpras School Asset Borrowing System' => 'sarpras',
            'Notes Management RESTful API' => 'notesApi',
            'Interactive Laravel AI Chatbot' => 'chatbot',
            'Student Academic Assessment & CRUD System' => 'assessmentCrud',
        ];
        $catMap = [
            'design' => 'Desain',
            '3d model' => 'Model 3D',
        ];
        $cpUpdated = 0;
        foreach (CodingProject::all() as $cp) {
            $normTitle = preg_replace('/\s*-\s*/', ' - ', str_replace(["\u{2014}", "\u{2013}"], '-', (string) $cp->title));
            $key = $cpMap[$normTitle] ?? $cpMap[$cp->title] ?? null;
            $dirty = false;

            if ($key && isset($idTranslations['projects']['items'][$key])) {
                $tr = $idTranslations['projects']['items'][$key];
                if (empty($cp->title_id) && ! empty($tr['title']) && $tr['title'] !== $cp->title) {
                    $cp->title_id = $tr['title'];
                    $dirty = true;
                }
                if (empty($cp->description_id) && ! empty($tr['desc'])) {
                    $cp->description_id = $tr['desc'];
                    $dirty = true;
                }
            }

            $catNorm = mb_strtolower(trim((string) $cp->category));
            if (empty($cp->category_id) && isset($catMap[$catNorm])) {
                $cp->category_id = $catMap[$catNorm];
                $dirty = true;
            }

            if ($dirty) {
                $cp->save();
                $cpUpdated++;
            }
        }

        $gpMap = [
            "Master of Ceremony - One's Harmony 2.0" => 'item1',
            'Event Committee - Bulan Bahasa 2025' => 'item2',
            "Logistics Committee - One's Harmony 2025" => 'item3',
            'Master of Ceremony - Project Kolaborasi Nusantara' => 'item4',
            'Orientation Committee - MPLS SMKN 1 Depok' => 'item5',
            'Organizing Chairman - Student Council Plenary Assembly 2025' => 'item6',
        ];
        $gpUpdated = 0;
        foreach (Project::all() as $gp) {
            $normTitle = preg_replace('/\s*-\s*/', ' - ', str_replace(["\u{2014}", "\u{2013}"], '-', (string) $gp->title));
            $key = $gpMap[$normTitle] ?? $gpMap[$gp->title] ?? null;
            if (! $key || ! isset($idTranslations['gallery'][$key])) {
                continue;
            }
            $tr = $idTranslations['gallery'][$key];
            $dirty = false;
            if (empty($gp->title_id) && ! empty($tr['title'])) {
                $gp->title_id = $tr['title'];
                $dirty = true;
            }
            if (empty($gp->description_id) && ! empty($tr['desc'])) {
                $gp->description_id = $tr['desc'];
                $dirty = true;
            }
            if ($dirty) {
                $gp->save();
                $gpUpdated++;
            }
        }

        Cache::forget('portfolio.home.data');

        $this->info("Backfill complete: Educations={$eduUpdated}, Skills={$skillsUpdated}, CodingProjects={$cpUpdated}, GalleryProjects={$gpUpdated}");

        return self::SUCCESS;
    }
}
