<?php

/*
 * Structured case study metadata for flagship portfolio projects.
 * Keeps public case-study storytelling and private-repository notices clean
 * without altering the existing admin CRUD table schema.
 */
return [
    'smkn 1 depok e-voting system' => [
        'key' => 'evote',
        'featured' => true,
        'is_upcoming' => false,
        'status' => [
            'en' => 'Completed · Featured',
            'id' => 'Selesai · Unggulan',
        ],
        'scope' => [
            'en' => 'Individual Project (Mentor-Guided)',
            'id' => 'Proyek Individu (Dibimbing Mentor)',
        ],
        'repo_note' => [
            'en' => 'Private School Repository',
            'id' => 'Repositori Sekolah Privat',
        ],
        'metrics' => [
            [
                'value' => '1,000-1,500',
                'label_en' => 'Eligible voters (grades 10-12, teachers, staff)',
                'label_id' => 'Pemilih (kelas 10-12, guru, staf)',
            ],
            [
                'value' => '2 MPK + 3 OSIS',
                'label_en' => 'MPK pairs & OSIS candidates',
                'label_id' => 'Pasangan MPK & kandidat OSIS',
            ],
            [
                'value' => '2-3h -> Live',
                'label_en' => 'Manual counting replaced by real-time tally',
                'label_id' => 'Hitung manual menjadi rekap real-time',
            ],
            [
                'value' => '0 Invalid',
                'label_en' => 'Submitted ballots + Excel export',
                'label_id' => 'Suara masuk + ekspor Excel',
            ],
        ],
        'challenge' => [
            'en' => 'The day before election day, school tablets running older Android/Chrome versions displayed a blank white screen when opening the ballot interface.',
            'id' => 'Sehari sebelum hari pemilihan, tablet sekolah dengan Android/Chrome versi lama menampilkan layar putih kosong saat membuka halaman bilik suara.',
        ],
        'resolution' => [
            'en' => 'Removed an incompatible plugin, lowered JS/CSS build targets, added compatibility polyfills, and adjusted server connection settings for stable operation on school Wi-Fi.',
            'id' => 'Menghapus plugin yang tidak kompatibel, menurunkan target build JS/CSS, menambahkan polyfill kompatibilitas, dan menyesuaikan pengaturan koneksi server agar stabil di jaringan Wi-Fi sekolah.',
        ],
        'lesson' => [
            'en' => "Think about real users' devices from the start, not only after the app is finished.",
            'id' => 'Pikirkan perangkat nyata pengguna sejak awal, bukan hanya setelah aplikasi selesai dibangun.',
        ],
        'screenshots' => [
            [
                'src' => 'images/coding-projects/project_1791536588_6ac8adcc175fa.webp',
                'alt_en' => 'OSIS election voting booth interface showing anonymous session indicator and three verified candidate cards.',
                'alt_id' => 'Antarmuka bilik suara pemilihan OSIS dengan indikator sesi anonim dan tiga kartu kandidat terverifikasi.',
                'caption_en' => 'Voting UI: Anonymous booth session with verified candidate ballot selection.',
                'caption_id' => 'UI Pemungutan Suara: Sesi bilik anonim dengan pilihan kandidat terverifikasi.',
            ],
        ],
    ],
    'website bkk smkn 1 depok' => [
        'key' => 'bkk',
        'featured' => true,
        'is_upcoming' => true,
        'status' => [
            'en' => 'In Development · Target 2027',
            'id' => 'Dalam Pengembangan · Target 2027',
        ],
        'scope' => [
            'en' => 'Team Project · Code Architect & Backend Developer',
            'id' => 'Proyek Tim · Code Architect & Backend Developer',
        ],
        'repo_note' => [
            'en' => 'Private Team Repository',
            'id' => 'Repositori Tim Privat',
        ],
        'blueprint_title' => 'BKK SMKN 1 Depok',
        'blueprint_subtitle' => [
            'en' => 'Career Center Job Portal · Target Launch 2027',
            'id' => 'Portal Kerja Bursa Kerja Khusus · Target Rilis 2027',
        ],
        'metrics' => [],
        'challenge' => null,
        'resolution' => null,
        'lesson' => null,
        'screenshots' => [],
    ],
];
