<?php

namespace Modules;

use File;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Route;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $config = DB::table('sys_options')->get()->pluck('option_value', 'option_name');
        Config::set('mail.from.name', $config['sender_name']);
        Config::set('mail.from.address', $config['sender_email']);
        Config::set('mail.mailers.smtp.host', $config['smtp_host']);
        Config::set('mail.mailers.smtp.port', $config['smtp_port']);
        Config::set('mail.mailers.smtp.username', $config['smtp_username']);
        Config::set('mail.mailers.smtp.password', $config['smtp_password']);
        Config::set('mail.mailers.smtp.encryption', $config['smtp_encryption']);
        $listModule = array_map('basename', File::directories(__DIR__));
        foreach ($listModule as $module) {
            // Khai báo route
            if (File::exists(__DIR__ . '/' . $module . '/Routes/web.php')) {
                Route::group(['middleware' => 'web', 'namespace' => 'Modules\\' . $module], function () use ($module) {
                    $this->loadRoutesFrom(__DIR__ . '/' . $module . '/Routes/web.php');
                });
            }
            // Khai báo migration
            if (File::exists(__DIR__ . '/' . $module . "/Database/Migrations")) {
                $this->loadMigrationsFrom(__DIR__ . '/' . $module . "/Database/Migrations");
            }
            // Khai báo View
            if (is_dir(__DIR__ . '/' . $module . '/Views')) {
                $this->loadViewsFrom(__DIR__ . '/' . $module . '/Views', $module);
            }
        }
    }
    public function register() {}
}
