<?php

return [
    'name'     => 'Elis Nurhidayati',
    'nickname' => 'Elis',
    'status'   => 'Fresh graduate, Sarjana Terapan (D4) Teknik Informatika',
    'school'   => 'Politeknik Negeri Malang',
    'gpa'      => '3,54/4,00',
    'location' => 'Probolinggo, East Java, Indonesia',
    'email'    => env('PORTFOLIO_EMAIL', env('MAIL_FROM_ADDRESS')),
    'linkedin' => 'https://www.linkedin.com/in/elis-nurhidayati',
    'github'   => 'https://github.com/elisnurhidayati',
    'cv'       => '/cv/CV_Elis_Nurhidayati.pdf',

    'intro' => 'A Fresh Graduate Informatics Engineering from Politeknik Negeri Malang, with an interest in Full Stack development and the professional application of AI in the workplace.',

    'highlights' => [
        [
            'label' => '01 — APPROACH',
            'title' => 'Analytical Thinking',
            'text'  => 'Breaking down complex problems into structured and practical solutions',
        ],
        [
            'label' => '02 — PRINCIPLE',
            'title' => 'Detail-Oriented',
            'text'  => 'Prioritizing clarity, usability, and attention to detail in every development process',
        ],
    ],

    'ghost_words' => ['Full Stack Developer', 'AI Enthusiast', 'Problem Solver', 'Lifelong Learner'],

    'languages' => [
        ['name' => 'Indonesia', 'level' => 'Fasih'],
        ['name' => 'Inggris', 'level' => 'Dasar (TOEIC 495)'],
    ],

    ...require __DIR__.'/portfolio_data.php',
];