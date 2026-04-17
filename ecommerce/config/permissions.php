<?php

return [
    'roles' => [
        'admin' => 'Administrator',
        'manager' => 'Manager',
        'customer' => 'Customer',
    ],
    'permissions' => [
        'products' => ['view', 'create', 'update', 'delete'],
        'orders' => ['view', 'create', 'update', 'delete'],
        'users' => ['view', 'create', 'update', 'delete'],
    ],
];
