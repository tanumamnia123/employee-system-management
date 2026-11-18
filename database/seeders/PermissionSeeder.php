<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Spatie permission cache clear
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $now = now();

        // First create parent menus
        $parentMenus = [
            [
                'name' => 'dashboard',
                'label' => 'Dashboard',
                'sort_order' => 1,
            ],
            [
                'name' => 'role_permissions',
                'label' => 'Role & Permissions',
                'sort_order' => 2,
            ],
            [
                'name' => 'employee',
                'label' => 'Employee',
                'sort_order' => 6,
            ],
            [
                'name' => 'location mangemnent',
                'label' => 'Location Mangemnent',
                'sort_order' => 11,
            ],
            [
                'name' => 'company',
                'label' => 'Company',
                'sort_order' => 14,
            ],
        ];

        foreach ($parentMenus as $menu) {
            DB::table('permissions')->updateOrInsert(
                [
                    'name' => $menu['name'],
                    'guard_name' => 'web',
                ],
                [
                    'label' => $menu['label'],
                    'parent_id' => null,
                    'sort_order' => $menu['sort_order'],
                    'type' => 'menu',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // Get parent menu IDs dynamically
        $rolePermissionsId = DB::table('permissions')
            ->where('name', 'role_permissions')
            ->where('guard_name', 'web')
            ->value('id');

        $employeeId = DB::table('permissions')
            ->where('name', 'employee')
            ->where('guard_name', 'web')
            ->value('id');

        $locationManagementId = DB::table('permissions')
            ->where('name', 'location mangemnent')
            ->where('guard_name', 'web')
            ->value('id');

        // Child menus
        $childMenus = [
            [
                'name' => 'role',
                'label' => 'Role',
                'parent_id' => $rolePermissionsId,
                'sort_order' => 3,
                'type' => 'menu',
            ],
            [
                'name' => 'permission',
                'label' => 'Permission',
                'parent_id' => $rolePermissionsId,
                'sort_order' => 4,
                'type' => 'menu',
            ],
            [
                'name' => 'department',
                'label' => 'Department',
                'parent_id' => $rolePermissionsId,
                'sort_order' => 5,
                'type' => 'menu',
            ],
            [
                'name' => 'location',
                'label' => 'Location',
                'parent_id' => $locationManagementId,
                'sort_order' => 12,
                'type' => 'menu',
            ],
            [
                'name' => 'location assignment',
                'label' => 'Location Assignment',
                'parent_id' => $locationManagementId,
                'sort_order' => 13,
                'type' => 'menu',
            ],
        ];

        foreach ($childMenus as $menu) {
            DB::table('permissions')->updateOrInsert(
                [
                    'name' => $menu['name'],
                    'guard_name' => 'web',
                ],
                [
                    'label' => $menu['label'],
                    'parent_id' => $menu['parent_id'],
                    'sort_order' => $menu['sort_order'],
                    'type' => $menu['type'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // Employee action permissions
        $employeeActions = [
            ['name' => 'employee_view', 'label' => 'View', 'sort_order' => 7],
            ['name' => 'employee_create', 'label' => 'Create', 'sort_order' => 8],
            ['name' => 'employee_edit', 'label' => 'Edit', 'sort_order' => 9],
            ['name' => 'employee_delete', 'label' => 'Delete', 'sort_order' => 10],
        ];

        foreach ($employeeActions as $action) {
            DB::table('permissions')->updateOrInsert(
                [
                    'name' => $action['name'],
                    'guard_name' => 'web',
                ],
                [
                    'label' => $action['label'],
                    'parent_id' => $employeeId,
                    'sort_order' => $action['sort_order'],
                    'type' => 'action',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // Clear permission cache again
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
