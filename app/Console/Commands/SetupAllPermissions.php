<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SetupAllPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:setup-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup all admin permissions and assign to roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Setting up all Admin permissions...');

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all modules and their permissions
        $modules = [
            'dashboard' => ['view'],
            'news' => ['view', 'create', 'edit', 'delete', 'config'],
            'banner' => ['view', 'create', 'edit', 'delete', 'group'],
            'category' => ['view', 'create', 'edit', 'delete'],
            'video' => ['view', 'create', 'edit', 'delete'],
            'user' => ['view', 'create', 'edit', 'delete'],
            'user_admin' => ['view', 'create', 'edit', 'delete', 'toggle_status'],
            'comment' => ['view', 'create', 'edit', 'delete'],
            'chart' => ['view'],
            'config' => ['view', 'edit'],
            'permissions' => ['view', 'create', 'edit', 'delete', 'assign'],
            'file_manager' => ['view', 'upload', 'create_folder', 'delete', 'rename'],
            'email_template' => ['view', 'create', 'edit', 'delete'],
            'news_email' => ['view', 'send'],
        ];

        $this->info('Creating permissions...');
        $allPermissions = [];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $permissionName = "{$module}.{$action}";
                $permission = Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => 'web'
                ]);
                $allPermissions[] = $permissionName;
                $this->line("✓ Created permission: {$permissionName}");
            }
        }

        // Get or create roles
        $superAdminRole = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web'
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        $editorRole = Role::firstOrCreate([
            'name' => 'editor',
            'guard_name' => 'web'
        ]);

        $this->info('Assigning permissions to roles...');

        // Assign all permissions to super admin
        $superAdminRole->givePermissionTo($allPermissions);
        $this->line("✓ Assigned all permissions to Super Admin");

        // Assign basic permissions to admin (excluding user_admin and permissions management)
        $adminPermissions = Permission::whereNotIn('name', [
            'user_admin.create',
            'user_admin.delete',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',
            'permissions.assign',
            'config.edit'
        ])->get();
        $adminRole->givePermissionTo($adminPermissions);
        $this->line("✓ Assigned basic permissions to Admin");

        // Assign limited permissions to editor (only content management)
        $editorPermissions = Permission::whereIn('name', [
            'dashboard.view',
            'news.view',
            'news.create',
            'news.edit',
            'banner.view',
            'banner.create',
            'banner.edit',
            'category.view',
            'category.create',
            'category.edit',
            'video.view',
            'video.create',
            'video.edit',
            'comment.view',
            'comment.edit',
            'file_manager.view',
            'file_manager.upload',
            'file_manager.create_folder',
            'email_template.view',
            'news_email.view',
        ])->get();
        $editorRole->givePermissionTo($editorPermissions);
        $this->line("✓ Assigned limited permissions to Editor");

        $this->info('All Admin permissions setup completed successfully!');

        // Display summary table
        $this->table(
            ['Role', 'Permissions Count', 'Description'],
            [
                ['Super Admin', count($allPermissions), 'Full access to all features'],
                ['Admin', count($adminPermissions), 'Full access except user admin and permissions management'],
                ['Editor', count($editorPermissions), 'Content management only'],
            ]
        );

        $this->info('Permission Summary by Module:');
        foreach ($modules as $module => $actions) {
            $this->line("• {$module}: " . implode(', ', $actions));
        }

        return 0;
    }
}
