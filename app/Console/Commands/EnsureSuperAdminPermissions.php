<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class EnsureSuperAdminPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:ensure-super-admin-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ensure super_admin role has all permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Ensuring super_admin role has all permissions...');

        // Get or create super_admin role
        $superAdminRole = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web'
        ]);

        $this->info("Found super_admin role (ID: {$superAdminRole->id})");

        // Get all permissions
        $permissions = Permission::all();
        $this->info("Total permissions found: {$permissions->count()}");

        // Assign all permissions to super_admin role
        $superAdminRole->givePermissionTo($permissions);

        // Verify
        $rolePermissions = $superAdminRole->getAllPermissions();
        $this->info("Super admin role now has {$rolePermissions->count()} permissions");

        // Show some permissions as example
        $this->info("Sample permissions for super_admin:");
        $rolePermissions->take(10)->each(function ($permission) {
            $this->line("  - {$permission->name}");
        });

        if ($rolePermissions->count() > 10) {
            $this->line("  ... and " . ($rolePermissions->count() - 10) . " more");
        }

        $this->info("✅ Super admin role now has all permissions!");

        return 0;
    }
}
