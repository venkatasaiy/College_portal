<?php
declare(strict_types=1);

return [
    'roles' => [
        'admin',
        'management',
        'principal',
        'hod',
        'staff',
        'student',
    ],
    'role_hierarchy' => [
        'admin' => 100,
        'management' => 90,
        'principal' => 80,
        'hod' => 60,
        'staff' => 40,
        'student' => 10,
    ],
];
