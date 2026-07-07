<?php

return [
    'capital-tracker' => [
        'name' => 'Capital Tracker',
        'label' => 'seat-capital-tracker::sidebar.capital_tracker',
        'icon' => 'fas fa-rocket',
        'route_segment' => 'capital-tracker',
        'permission' => 'seat-capital-tracker.view',
        'entries' => [
            [
                'name' => 'Dashboard',
                'label' => 'seat-capital-tracker::sidebar.dashboard',
                'icon' => 'fas fa-chart-line',
                'route' => 'capital-tracker.index',
                'permission' => 'seat-capital-tracker.view',
            ],
            [
                'name' => 'Settings',
                'label' => 'seat-capital-tracker::sidebar.settings',
                'icon' => 'fas fa-cog',
                'route' => 'capital-tracker.settings',
                'permission' => 'seat-capital-tracker.settings',
            ],
        ],
    ],
];
