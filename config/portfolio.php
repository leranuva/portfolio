<?php

return [
    'editorial_timezone' => 'America/New_York',
    'calendly_hosts' => ['calendly.com', 'www.calendly.com'],
    // Keep existing fragment URLs to preserve inbound links.
    'navigation' => [
        'work' => ['fragment' => 'case-studies'],
        'projects' => ['fragment' => 'portfolio'],
        'demos' => ['route' => 'demos.index'],
        'services' => ['fragment' => 'offers'],
        'about' => ['fragment' => 'about'],
        'insights' => ['fragment' => 'blog'],
        'contact' => ['fragment' => 'contact'],
    ],
];
