<?php

return [
    'name' => env('ADMIN_NAME', 'Website Administrator'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),

    'sidebar' => [
        'dashboard' => ['group' => 'Overview', 'label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
        'tool_categories' => ['group' => 'Content', 'label' => 'Tool Categories', 'route' => 'admin.tool-categories.index', 'active' => 'admin.tool-categories.*', 'icon' => 'folder'],
        'tools' => ['group' => 'Content', 'label' => 'Tools', 'route' => 'admin.tools.index', 'active' => 'admin.tools.*', 'icon' => 'tools'],
        'settings' => ['group' => 'Configuration', 'label' => 'Website Settings', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*', 'icon' => 'settings', 'confirm_edit' => true],
        'website' => ['group' => 'Configuration', 'label' => 'View Website', 'route' => 'home', 'icon' => 'external', 'new_tab' => true],
        'sign_out' => ['label' => 'Sign out', 'route' => 'admin.logout', 'icon' => 'exit'],
    ],

    'sidebar_icons' => [
        'dashboard' => ['label' => 'Dashboard', 'symbol' => '▦'],
        'folder' => ['label' => 'Folder', 'symbol' => '▤'],
        'tools' => ['label' => 'Tools', 'symbol' => '⚒︎'],
        'settings' => ['label' => 'Settings', 'symbol' => '⚙︎'],
        'external' => ['label' => 'External link', 'symbol' => '↗'],
        'exit' => ['label' => 'Exit', 'symbol' => '⇥'],
        'home' => ['label' => 'Home', 'symbol' => '⌂'],
        'star' => ['label' => 'Star', 'symbol' => '★'],
        'list' => ['label' => 'List', 'symbol' => '☰'],
    ],
];
