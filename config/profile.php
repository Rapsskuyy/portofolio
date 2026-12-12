<?php

/*
 * Single source of truth for public contact details and downloadable files.
 * Override any value per environment through .env.
 */
return [
    'name' => 'Raffa Nur Musyaffa',
    'email' => env('PROFILE_EMAIL', 'raffanurmusyaffa0712@gmail.com'),
    'phone_display' => env('PROFILE_PHONE_DISPLAY', '+62 815 8476 0025'),
    'phone_e164' => env('PROFILE_PHONE_E164', '6281584760025'),
    'github_url' => env('PROFILE_GITHUB_URL', 'https://github.com/Rapsskuyy'),
    'instagram_url' => env('PROFILE_INSTAGRAM_URL', 'https://www.instagram.com/rrapskuy/'),
    'linkedin_url' => env('PROFILE_LINKEDIN_URL', 'https://www.linkedin.com/in/raffa-nur'),
    'cv_path' => 'files/raffa-nur-musyaffa-cv.pdf',
    'location' => 'Depok, West Java, Indonesia',
];
