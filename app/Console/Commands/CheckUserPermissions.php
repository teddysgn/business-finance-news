<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\User\Models\User;

class CheckUserPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:check-user-permissions {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check permissions of a user by email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }

        $this->info("=== User Information ===");
        $this->info("Name: {$user->full_name}");
        $this->info("Email: {$user->email}");
        $this->info("ID: {$user->id}");

        $this->info("\n=== Roles ===");
        $roles = $user->roles;
        if ($roles->count() > 0) {
            $roles->each(function ($role) {
                $this->line("  - {$role->name}");
            });
        } else {
            $this->line("  No roles assigned");
        }

        $this->info("\n=== Permissions ===");
        $permissions = $user->getAllPermissions();
        $this->info("Total permissions: {$permissions->count()}");

        if ($permissions->count() > 0) {
            $this->info("Sample permissions:");
            $permissions->take(15)->each(function ($permission) {
                $this->line("  - {$permission->name}");
            });

            if ($permissions->count() > 15) {
                $this->line("  ... and " . ($permissions->count() - 15) . " more");
            }
        }

        return 0;
    }
}
