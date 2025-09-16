<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class CreateNewsDemo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'news:demo {--clean : Clear existing demo data first}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create demo news groups and articles with sample data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting News Demo Creation...');

        // Check if clean flag is set
        if ($this->option('clean')) {
            if ($this->confirm('This will delete all existing news and news groups. Are you sure?')) {
                $this->info('🧹 Cleaning existing data...');
                $this->cleanExistingData();
            } else {
                $this->info('Demo creation cancelled.');
                return;
            }
        }

        // Create demo image
        $this->info('📸 Creating demo image...');
        $this->createDemoImage();

        // Run seeders
        $this->info('⚙️ Creating news settings...');
        Artisan::call('db:seed', [
            '--class' => 'NewsSettingSeeder'
        ]);
        $this->info('✅ News settings created successfully!');

        $this->info('🏷️ Creating tags...');
        Artisan::call('db:seed', [
            '--class' => 'TagsDemoSeeder'
        ]);
        $this->info('✅ Tags created successfully!');

        $this->info('📰 Creating news groups...');
        Artisan::call('db:seed', [
            '--class' => 'NewsGroupDemoSeeder'
        ]);
        $this->info('✅ News groups created successfully!');

        $this->info('📝 Creating news articles...');
        Artisan::call('db:seed', [
            '--class' => 'NewsDemoSeeder'
        ]);
        $this->info('✅ News articles created successfully!');

        $this->info('🎉 Demo data creation completed!');

        // Display summary
        $this->displaySummary();
    }

    private function cleanExistingData()
    {
        // Delete news and related data
        \Illuminate\Support\Facades\DB::table('news_tag_pivot')->delete();
        \Illuminate\Support\Facades\DB::table('news')->delete();
        \Illuminate\Support\Facades\DB::table('news_group')->delete();
        \Illuminate\Support\Facades\DB::table('news_tags')->delete();
        \Illuminate\Support\Facades\DB::table('friendly_link')
            ->whereIn('module', ['news'])
            ->delete();

        $this->info('✅ Existing data cleaned!');
    }

    private function createDemoImage()
    {
        // Create uploads directory if it doesn't exist
        $uploadsPath = public_path('uploads');
        if (!File::exists($uploadsPath)) {
            File::makeDirectory($uploadsPath, 0755, true);
        }

        $demoImagePath = public_path('uploads/demo.png');

        // If demo image doesn't exist, create a simple one or download a placeholder
        if (!File::exists($demoImagePath)) {
            try {
                // Try to download a placeholder image
                $response = Http::get('https://via.placeholder.com/800x400/4F46E5/FFFFFF?text=DEMO+NEWS');

                if ($response->successful()) {
                    File::put($demoImagePath, $response->body());
                    $this->info('✅ Demo image downloaded successfully!');
                } else {
                    // Create a simple text file as fallback
                    $this->createSimpleDemoImage($demoImagePath);
                }
            } catch (\Exception $e) {
                $this->createSimpleDemoImage($demoImagePath);
            }
        } else {
            $this->info('✅ Demo image already exists!');
        }
    }

    private function createSimpleDemoImage($path)
    {
        // Create a simple SVG as demo image
        $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="800" height="400" xmlns="http://www.w3.org/2000/svg">
  <rect width="800" height="400" fill="#4F46E5"/>
  <text x="400" y="200" font-family="Arial, sans-serif" font-size="36" fill="white" text-anchor="middle" dominant-baseline="middle">DEMO NEWS</text>
  <text x="400" y="250" font-family="Arial, sans-serif" font-size="18" fill="white" text-anchor="middle" dominant-baseline="middle">Sample Image</text>
</svg>';

        // Save as SVG, but rename to .png for simplicity
        File::put($path, $svg);
        $this->info('✅ Simple demo image created!');
    }

    private function displaySummary()
    {
        $newsGroupsCount = \Modules\News\Models\News_Group::count();
        $newsCount = \Modules\News\Models\News::count();
        $tagsCount = \App\Models\NewsTag::count();

        $this->newLine();
        $this->info('📊 Demo Data Summary:');
        $this->table(
            ['Type', 'Count'],
            [
                ['Tags', $tagsCount],
                ['News Groups', $newsGroupsCount],
                ['News Articles', $newsCount],
            ]
        );

        $this->newLine();
        $this->info('🌐 You can now visit:');
        $this->line('  - Admin Panel: /admin/news');
        $this->line('  - Categories: /admin/category');
        $this->line('  - News Config: /admin/news/config');

        $this->newLine();
        $this->info('💡 Tip: Use --clean flag to reset demo data: php artisan news:demo --clean');
    }
}
