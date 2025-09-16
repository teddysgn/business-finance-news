<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\PermissionSeeder;
use Spatie\Permission\Models\Permission;

class UpdateAdminPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:update-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update admin permissions with all new permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating admin permissions...');

        try {
            // Run the permission seeder
            $seeder = new PermissionSeeder();
            $seeder->run();

            $this->info('Admin permissions updated successfully!');
            $this->info('New permissions added:');
            $this->info('- Tags management (view, create, edit, delete, toggle_status, search, popular)');
            $this->info('- Enhanced comment management (approve, reject, spam, bulk operations, export, auto_moderation)');
            $this->info('- Sensitive words management (view, create, edit, delete, toggle_status, bulk_delete, import)');
            $this->info('- Enhanced news management (bulk_delete)');
            $this->info('- Enhanced video management (toggle_status, toggle_featured)');
            $this->info('- Enhanced user management (export, update_status)');
            $this->info('- Enhanced config management (test_smtp, test_email)');
            $this->info('- Enhanced email template management (preview, toggle_status)');
            $this->info('- Enhanced news email management (history, unsubscribe)');
            $this->info('- File manager permissions (view, upload, create_folder, delete, rename)');

            $this->addMissingPermissions();
        } catch (\Exception $e) {
            $this->error('Error updating permissions: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    protected function addMissingPermissions()
    {
        $missingPermissions = [
            'news.toggle_featured',
            'news.export',
            'banner.toggle_status',
            'category.toggle_status',
            'user.bulk_delete',
            'email_template.test_smtp',
            'email_template.test_email',
        ];

        foreach ($missingPermissions as $permission) {
            if (!Permission::where('name', $permission)->exists()) {
                Permission::create([
                    'name' => $permission,
                    'guard_name' => 'web'
                ]);
                $this->info("Created permission: {$permission}");
            }
        }
    }
}
