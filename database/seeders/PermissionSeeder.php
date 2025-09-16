<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Modules\User\Models\User;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all modules and their permissions
        $modules = [
            'dashboard' => ['view'],
            'news' => ['view', 'create', 'edit', 'delete', 'config', 'bulk_delete', 'toggle_featured', 'export'],
            'banner' => ['view', 'create', 'edit', 'delete', 'group', 'toggle_status'],
            'category' => ['view', 'create', 'edit', 'delete', 'toggle_status'],
            'video' => ['view', 'create', 'edit', 'delete', 'toggle_status', 'toggle_featured'],
            'user' => ['view', 'create', 'edit', 'delete', 'export', 'update_status', 'bulk_delete'],
            'user_admin' => ['view', 'create', 'edit', 'delete', 'toggle_status'],
            'comment' => ['view', 'create', 'edit', 'delete', 'approve', 'reject', 'spam', 'bulk_approve', 'bulk_reject', 'bulk_delete', 'export', 'auto_moderation'],
            'sensitive_words' => ['view', 'create', 'edit', 'delete', 'toggle_status', 'bulk_delete', 'import'],
            'chart' => ['view'],
            'config' => ['view', 'edit', 'test_smtp', 'test_email'],
            'permissions' => ['view', 'create', 'edit', 'delete', 'assign'],
            'file_manager' => ['view', 'upload', 'create_folder', 'delete', 'rename'],
            'email_template' => ['view', 'create', 'edit', 'delete', 'preview', 'toggle_status', 'test_smtp', 'test_email'],
            'news_email' => ['view', 'send', 'history', 'unsubscribe'],
            'tags' => ['view', 'create', 'edit', 'delete', 'toggle_status', 'search', 'popular'],
        ];

        // Create permissions
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $permissionName = "{$module}.{$action}";
                if (!Permission::where('name', $permissionName)->where('guard_name', 'web')->exists()) {
                    Permission::create([
                        'name' => $permissionName,
                        'guard_name' => 'web'
                    ]);
                }
            }
        }

        // Create roles
        $superAdminRole = Role::create([
            'name' => 'super_admin',
            'guard_name' => 'web'
        ]);

        $adminRole = Role::create([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        $editorRole = Role::create([
            'name' => 'editor',
            'guard_name' => 'web'
        ]);

        // Assign all permissions to super admin
        $superAdminRole->givePermissionTo(Permission::all());

        // Ensure super_admin role always has all permissions (even new ones added later)
        $this->command->info("Super admin role has all " . Permission::count() . " permissions");

        // Assign basic permissions to admin (excluding user_admin and permissions management)
        $adminPermissions = Permission::whereNotIn('name', [
            'user_admin.create',
            'user_admin.delete',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',
            'permissions.assign',
            'config.edit',
            'config.test_smtp',
            'config.test_email'
        ])->get();
        $adminRole->givePermissionTo($adminPermissions);

        // Assign limited permissions to editor (only content management)
        $editorPermissions = Permission::whereIn('name', [
            'dashboard.view',
            'news.view',
            'news.create',
            'news.edit',
            'news.toggle_featured',
            'banner.view',
            'banner.create',
            'banner.edit',
            'category.view',
            'category.create',
            'category.edit',
            'video.view',
            'video.create',
            'video.edit',
            'video.toggle_featured',
            'comment.view',
            'comment.edit',
            'comment.approve',
            'comment.reject',
            'comment.spam',
            'sensitive_words.view',
            'sensitive_words.create',
            'sensitive_words.edit',
            'chart.view',
            'file_manager.view',
            'file_manager.upload',
            'file_manager.create_folder',
            'email_template.view',
            'news_email.view',
            'tags.view',
            'tags.create',
            'tags.edit',
        ])->get();
        $editorRole->givePermissionTo($editorPermissions);

        // Assign super admin role to user with ID 1
        $superAdmin = User::find(1);
        if ($superAdmin) {
            $superAdmin->assignRole('super_admin');
        }

        // Assign admin role to user with ID 2 if exists
        $admin = User::find(2);
        if ($admin) {
            $admin->assignRole('admin');
        }

        $this->command->info('Permissions and roles created successfully!');
    }
}
