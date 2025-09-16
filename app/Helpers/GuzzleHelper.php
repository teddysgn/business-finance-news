<?php

namespace App\Helpers;

use GuzzleHttp\Client;

class GuzzleHelper
{
    /**
     * Create a Guzzle client with SSL certificate configuration
     *
     * @param array $options Additional options for the client
     * @return Client
     */
    public static function createClient(array $options = [])
    {
        $defaultOptions = [
            'verify' => config('socialite.ssl_certificate_path', 'C:\laragon\etc\ssl\cacert.pem'),
            'timeout' => config('socialite.guzzle_options.timeout', 30),
            'connect_timeout' => config('socialite.guzzle_options.connect_timeout', 10),
            'headers' => [
                'User-Agent' => 'Laravel-Socialite/1.0',
            ],
        ];

        $options = array_merge($defaultOptions, $options);

        return new Client($options);
    }

    /**
     * Check if SSL certificate file exists
     *
     * @return bool
     */
    public static function certificateExists()
    {
        $path = config('socialite.ssl_certificate_path', 'C:\laragon\etc\ssl\cacert.pem');
        return file_exists($path);
    }

    /**
     * Get SSL certificate path
     *
     * @return string
     */
    public static function getCertificatePath()
    {
        return config('socialite.ssl_certificate_path', 'C:\laragon\etc\ssl\cacert.pem');
    }

    /**
     * Test SSL connection to a URL
     *
     * @param string $url
     * @return array
     */
    public static function testConnection($url)
    {
        try {
            $client = self::createClient();
            $response = $client->get($url);

            return [
                'success' => true,
                'status_code' => $response->getStatusCode(),
                'message' => 'Connection successful'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'status_code' => null,
                'message' => $e->getMessage()
            ];
        }
    }
}
