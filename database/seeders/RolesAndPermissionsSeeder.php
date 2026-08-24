<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Permission naming convention used by the project's Filament traits:
     *   {Resource}:{ability}  e.g. Product:edit, Order:access
     * Abilities: access, view, create, edit, delete, force_delete
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $resources = [
            'Product', 'Category', 'Department', 'Style', 'Size', 'Color',
            'Brand', 'Collection', 'Order', 'User', 'Banner', 'Page',
            'ContactMessage', 'Setting',
        ];
        $abilities = ['access', 'view', 'create', 'edit', 'delete', 'force_delete'];

        $allPermissions = [];
        foreach ($resources as $resource) {
            foreach ($abilities as $ability) {
                $name = "{$resource}:{$ability}";
                $allPermissions[$name] = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'SuperAdmin', 'guard_name' => 'web']);
        // SuperAdmin bypasses checks in ChecksPermissions — no permissions attached.

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(collect($allPermissions)->reject(
            fn (Permission $p) => str_starts_with($p->name, 'User:') || str_starts_with($p->name, 'Setting:')
        )->values());

        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
        $editor->syncPermissions(collect($allPermissions)->filter(
            fn (Permission $p) => preg_match('/^(Product|Category|Style|Brand|Collection|Banner|Page):/', $p->name)
                && ! str_contains($p->name, ':force_delete')
        )->values());
    }
}
