<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Module Access Rules
    |--------------------------------------------------------------------------
    |
    | Keep module-level access here so route files stay small and future
    | projects can reuse the same convention. Permissions can still be applied
    | inside controllers, Livewire components, policies, or specific routes.
    |
    */

    'access' => [
        'system' => [
            'roles' => ['developer', 'admin'],
        ],

        'car' => [
            'roles' => ['developer', 'admin', 'GM', 'user', 'staff'],
        ],

        'hre' => [
            'roles' => ['developer', 'admin', 'GM', 'admin-HRE', 'user-HRE'],
        ],

        'technician' => [
            'roles' => ['developer', 'admin', 'GM', 'user'],
        ],

        'user' => [
            'roles' => ['developer', 'admin', 'GM', 'admin-HRE', 'user-HRE', 'user'],
        ],

        'learning' => [
            'roles' => ['developer', 'admin', 'GM', 'admin-HRE', 'user-HRE', 'user'],
        ],
    ],
];
