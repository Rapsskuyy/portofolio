<?php

/*
 * Verified technical stack baseline derived from the finalized CV,
 * CodingProjectSeeder records, and this portfolio repository's package.json.
 * Merged with database hard skills so the public Skills panel stays accurate
 * and never drops custom entries added via the admin panel.
 */
return [
    'languages' => [
        'label' => 'Programming & Markup',
        'items' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Java', 'Kotlin'],
    ],
    'frameworks' => [
        'label' => 'Frameworks & Libraries',
        'items' => ['Laravel', 'Inertia.js', 'React', 'Bootstrap', 'Tailwind CSS'],
    ],
    'databases' => [
        'label' => 'Databases & Hosting',
        'items' => ['MySQL', 'Supabase', 'Vercel'],
    ],
    'tools' => [
        'label' => 'Workflow & Tools',
        'items' => ['Git', 'GitHub', 'Laragon', 'VS Code', 'Figma', 'Android Studio', 'Vite'],
    ],
    'secondary' => [
        'label' => 'Creative & Secondary Tools',
        'items' => ['Blender', 'Unity', 'Roblox', 'Canva'],
    ],
];
