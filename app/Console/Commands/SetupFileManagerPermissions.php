<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SetupFileManagerPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'file-manager:setup-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup file manager permissions and assign to roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Setting up File Manager permissions...');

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

        $this->info('Creating permissions...');
        foreach ($fileManagerPermissions as $permission) {
            $perm = Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
            $this->line("✓ Created permission: {$permission}");
        }

        // Get roles
        $superAdminRole = Role::where('name', 'super_admin')->first();
        $adminRole = Role::where('name', 'admin')->first();
        $editorRole = Role::where('name', 'editor')->first();

        if (!$superAdminRole) {
            $this->error('Super Admin role not found. Please run PermissionSeeder first.');
            return 1;
        }

        $this->info('Assigning permissions to roles...');

        // Assign permissions to super admin (all permissions)
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($fileManagerPermissions);
            $this->line("✓ Assigned all permissions to Super Admin");
        }

        // Assign permissions to admin (all file manager permissions)
        if ($adminRole) {
            $adminRole->givePermissionTo($fileManagerPermissions);
            $this->line("✓ Assigned all permissions to Admin");
        }

        // Assign limited permissions to editor (view, upload, create_folder only)
        if ($editorRole) {
            $editorRole->givePermissionTo([
                'file_manager.view',
                'file_manager.upload',
                'file_manager.create_folder',
            ]);
            $this->line("✓ Assigned limited permissions to Editor");
        }

        $this->info('File Manager permissions setup completed successfully!');

        $this->table(
            ['Role', 'Permissions'],
            [
                ['Super Admin', implode(', ', $fileManagerPermissions)],
                ['Admin', implode(', ', $fileManagerPermissions)],
                ['Editor', 'file_manager.view, file_manager.upload, file_manager.create_folder'],
            ]
        );

        return 0;
    }
}
