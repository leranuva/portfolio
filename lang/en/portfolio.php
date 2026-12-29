<?php

return [
    'navigation' => [
        'label' => 'Main navigation',
        'work' => 'Work',
        'services' => 'Services',
        'about' => 'About',
        'insights' => 'Insights',
        'contact' => 'Contact',
        'toggle_menu' => 'Toggle menu',
        'toggle_theme' => 'Toggle dark mode',
        'skip' => 'Skip to content',
    ],
    'hero' => [
        'contact' => 'Discuss a project',
        'work' => 'View selected work',
        'cv' => 'View CV',
    ],
    'case_studies' => [
        'title' => 'Case studies',
        'problem' => 'Client problem',
        'solution' => 'Solution delivered',
        'impact' => 'Impact',
        'technologies' => 'Technologies',
        'detail' => 'View project details',
        'items' => [
            'blue-draft-project' => [
                'title' => 'BlueDraft',
                'problem' => 'BlueDraft needed a modern, scalable web platform for NYC construction services with automated lead capture, email workflows, and district-specific pages.',
                'solution' => 'Built a responsive, fully scalable website with automated contact flows, multi-district pillar pages, lead scoring, email sequence automation, and an admin panel for internal management, improving lead conversion and operational efficiency.',
                'technologies' => ['Laravel 12', 'Livewire', 'Tailwind CSS v4', 'Filament 5', 'REST APIs'],
            ],
            'flat-rate-imports-quoting-system' => [
                'title' => 'Flat Rate Imports — Smart Import Quotation System',
                'problem' => 'Customers in Ecuador needed a simple way to calculate import costs, select shipping methods, and track U.S. purchases, while admins required full control over products, taxes, and content.',
                'solution' => 'Developed a Laravel 12 web application with Tailwind CSS & Alpine.js featuring a smart import quotation system, dynamic admin panel, theme management, shipment tracking, PDF export, and responsive Glassmorphism UI.',
                'technologies' => ['Laravel 12', 'PHP 8.2+', 'MySQL', 'Tailwind CSS 3.1', 'Alpine.js 3.4', 'Vite', 'Blade components', 'jsPDF'],
                'impact' => 'Streamlined import workflow, improved user experience, and provided admins with a scalable, secure management system.',
            ],
        ],
    ],
    'projects' => [
        'title' => 'Featured projects',
        'all' => 'All projects',
        'filter' => 'Filter projects by category',
        'detail' => 'View project',
        'empty' => 'No projects are currently published.',
        'no_results' => 'No projects in this category.',
        'result_count' => ':count projects shown',
        'single_result' => '1 project shown',
        'back' => 'Back to portfolio',
        'overview' => 'Project overview',
        'case' => 'Case study',
        'video_title' => 'Project video — :title',
        'live' => 'View live project',
        'contact' => 'Discuss a project',
    ],
];
