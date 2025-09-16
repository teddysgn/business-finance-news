<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Facades\Socialite;
use App\Helpers\GuzzleHelper;

class SocialiteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Configure Socialite with custom Guzzle client
        Socialite::extend('google', function ($app) {
            $config = $app['config']['services.google'];

            // Get Guzzle config with SSL certificate
            $guzzleConfig = $this->getGuzzleConfigWithFallback();

            return new \Laravel\Socialite\Two\GoogleProvider(
                $app['request'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect'],
                $guzzleConfig
            );
        });
    }

    private function getGuzzleConfigWithFallback()
    {
        // First try with custom certificate
        if (GuzzleHelper::certificateExists()) {
            return [
                'verify' => config('socialite.ssl_certificate_path', 'C:\laragon\etc\ssl\cacert.pem'),
                'timeout' => config('socialite.guzzle_options.timeout', 30),
                'connect_timeout' => config('socialite.guzzle_options.connect_timeout', 10),
                'headers' => [
                    'User-Agent' => 'Laravel-Socialite/1.0',
                ],
            ];
        }

        // Try with system certificate
        return [
            'verify' => true, // Use system certificate
            'timeout' => config('socialite.guzzle_options.timeout', 30),
            'connect_timeout' => config('socialite.guzzle_options.connect_timeout', 10),
            'headers' => [
                'User-Agent' => 'Laravel-Socialite/1.0',
            ],
        ];
    }
}
