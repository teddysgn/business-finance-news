<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\User\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssignAllPermissionsToAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:assign-all-permissions {email=admin@gmail.com}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign all permissions to admin user by email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        $this->info("Looking for user with email: {$email}");

        // Find user
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }

        $this->info("Found user: {$user->full_name} (ID: {$user->id})");

        // Get all permissions
        $permissions = Permission::all();
        $this->info("Total permissions found: {$permissions->count()}");

        // Get or create super_admin role
        $superAdminRole = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web'
        ]);

        // Assign super_admin role to user
        $user->assignRole($superAdminRole);
        $this->info("Assigned super_admin role to user");

        // Also assign all individual permissions
        $user->givePermissionTo($permissions);
        $this->info("Assigned all {$permissions->count()} permissions to user");

        // Verify
        $userPermissions = $user->getAllPermissions();
        $this->info("User now has {$userPermissions->count()} total permissions");

        // Show some permissions as example
        $this->info("Sample permissions:");
        $userPermissions->take(10)->each(function ($permission) {
            $this->line("  - {$permission->name}");
        });

        if ($userPermissions->count() > 10) {
            $this->line("  ... and " . ($userPermissions->count() - 10) . " more");
        }

        $this->info("✅ Successfully assigned all permissions to {$user->full_name} ({$email})");

        return 0;
    }
}
