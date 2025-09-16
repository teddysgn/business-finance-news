<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class FileManagerPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create file manager permissions
        $fileManagerPermissions = [
            'file_manager.view',
            'file_manager.upload',
            'file_manager.create_folder',
            'file_manager.delete',
            'file_manager.rename',
        ];

        foreach ($fileManagerPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Get roles
        $superAdminRole = Role::where('name', 'super_admin')->first();
        $adminRole = Role::where('name', 'admin')->first();
        $editorRole = Role::where('name', 'editor')->first();

        // Assign permissions to super admin (all permissions)
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($fileManagerPermissions);
        }

        // Assign permissions to admin (all file manager permissions)
        if ($adminRole) {
            $adminRole->givePermissionTo($fileManagerPermissions);
        }

        // Assign limited permissions to editor (view, upload, create_folder only)
        if ($editorRole) {
            $editorRole->givePermissionTo([
                'file_manager.view',
                'file_manager.upload',
                'file_manager.create_folder',
            ]);
        }

        $this->command->info('File Manager permissions created and assigned successfully!');
    }
}
