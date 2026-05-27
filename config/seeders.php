<?php

use Database\Seeders\AssignmentSeeder;
use Database\Seeders\BoxSeeder;
use Database\Seeders\Commun\SystemSeeder;
use Database\Seeders\Commun\DomainGroupSeeder;
use Database\Seeders\Commun\DomainSeeder;
use Database\Seeders\Commun\RoleSeeder;
use Database\Seeders\Commun\PermissionSeeder;
use Database\Seeders\Commun\UserSeeder;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\SessionSeeder;
use Database\Seeders\SucursalSeeder;
use Database\Seeders\TicketSeeder;

return [
    'local' => [
        SystemSeeder::class,
        DomainGroupSeeder::class,
        DomainSeeder::class,
        RoleSeeder::class,
        PermissionSeeder::class,
        UserSeeder::class,

        SucursalSeeder::class,
        SessionSeeder::class,
        ServiceSeeder::class,
        BoxSeeder::class,
        AssignmentSeeder::class,
        TicketSeeder::class,
    ],
    'dev' => [
        SystemSeeder::class,
        DomainGroupSeeder::class,
        DomainSeeder::class,
        RoleSeeder::class,
        PermissionSeeder::class,
        UserSeeder::class,

        SucursalSeeder::class,
        SessionSeeder::class,
        ServiceSeeder::class,
        BoxSeeder::class,
        AssignmentSeeder::class,
        TicketSeeder::class,
    ],
    'production' => [
        SystemSeeder::class,
        DomainGroupSeeder::class,
        DomainSeeder::class,
        RoleSeeder::class,
        PermissionSeeder::class,
        UserSeeder::class,

        SucursalSeeder::class,
        SessionSeeder::class,
        ServiceSeeder::class,
        BoxSeeder::class,
    ],
    'testing' => [
        SystemSeeder::class,
        DomainGroupSeeder::class,
        DomainSeeder::class,
        RoleSeeder::class,
        PermissionSeeder::class,
        UserSeeder::class,

        SucursalSeeder::class,
        SessionSeeder::class,
        ServiceSeeder::class,
        BoxSeeder::class,
        AssignmentSeeder::class,
        TicketSeeder::class,
    ],
];
